#!/bin/bash
#### Starting of the Deployment ####
echo "Starting the deployment"

#### Apache Server Path ####
app_path=/opt/bitnami/apache2/htdocs

#### DB Configuration Path ####
db_conf_path=$app_path/application/config/database.php

#### Extracting the Maria DB password ####
db_pwd=$(cat /home/bitnami/bitnami_application_password)

#### Check if apache is empty ####
if [ -z "$(ls -A $app_path/)" ]; then
echo "Htdocs is empty"
#### Cloning files from Gitlab repo ####
echo "Cloning the files from gitlab repo"
cd $app_path
git clone -b main --single-branch git@gitlab.com:waterandshark/website.git .
sudo rm -rf $app_path/vendor
composer install
cd
else
echo "Htdocs not empty"
#### Cleanup of the Website Files ####
echo "Website Deployment in progress"
cd $app_path
sudo rm -rf $app_path/*
sudo rm -rf $app_path/.*
#### Cloning files from Gitlab repo ####
echo "Cloning the files from gitlab repo"
git clone -b main --single-branch git@gitlab.com:waterandshark/website.git .
sudo rm -rf $app_path/vendor
composer install
cd
fi

#### Updating the DB password ####
echo "Updating the website configs"
sudo sed -i "s/'password' => ''/'password' => '$db_pwd'/" $db_conf_path
sudo mkdir $app_path/system/cache
sudo chmod 777 -R $app_path/system/cache
sudo chmod 777 -R $app_path/assets
#### End of the Deployment ####
echo "End of deployment"