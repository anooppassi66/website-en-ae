<!DOCTYPE html>
<html lang="en">

<head>
    <title>Finance Management and Consulting Services.</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="title" content="Finance Management and Consulting Services">
    <meta name="description"
        content="Waterandshark-Finance Management and Consulting Services in India for all size of business. Avail our services now!">
    <meta name="robots" content="" />
    <meta name="keywords" content="" />
    <link rel="canonical" href="<?php echo base_url(); ?>services" />
    <?php include_once ('headlink.php') ?>
</head>

<?php include_once ('tawk.php') ?>

<body>

<div
    class="lg:sticky top-0 bg-blue-light text-white z-[60] relative">
    <?php include_once ('header-light.php') ?>

        <!-- INDEX -->
    </div>

    <!-- Breadcrumb -->
    <div class="flex m-4 gap-2 lg:mx-48">
        <a href="<?php echo base_url(); ?>">
            <button class="flex gap-2 items-center font-outfit font-normal text-xs text-gray-500">Home</button>
        </a>
        <img src="<?php echo base_url(); ?>assets/icons/back-arrow-gray.svg" alt="Back" />
        <a href="<?php echo base_url(); ?>services">
            <button class="flex gap-2 items-center font-outfit font-normal text-xs text-black">Services</button>
        </a>
        
    </div>
    <!-- Banner -->
    <div class="relative flex flex-col w-full lg:px-0">
        <!-- Adjust image size to resize responsively without cropping -->
        <img src="<?php echo base_url(); ?>assets/images/services-banner1.png" 
            class="w-full max-h-96 object-contain lg:object-cover" 
            alt="">

        <div class="absolute top-0 left-0 w-full h-full flex items-center justify-start lg:justify-start text-white px-4">
            <div class="flex flex-col gap-2 py-8 text-left lg:text-left lg:pl-16">
                <!-- Make text responsive -->
                <div class="font-crimson font-semibold md:text-xl sm:text-sm lg:text-2xl lg:text-[2vw]">
                    Comprehensive Accounting and Legal<br> Solutions for Global Businesses
                </div>
                <div class="font-crimson text-white/80 font-normal text-xs mx-4 pt-8 lg:text-base lg:text-[1vw] lg:mx-0 lg:pt-16 lg:w-[60%] lg:float-right capitalize">
                    <?php 
                    $tempService = [];
                    foreach ($mainservices as $mainservice => $subservice) {
                        array_push($tempService, $subservice[0]->service_display_name);
                    }
                    echo str_replace("-", " ", implode(" | ", $tempService)); ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Services -->
    <div class="flex flex-col gap-8 ">
        <?php foreach ($mainservices as $mainservice => $subservice) { ?>
        <section class="items-stretch py-8 px-4 even:bg-gray-100 lg:pl-0 lg:pr-0 lg:py-0 flex flex-col gap-8 lg:flex-row">
            <div
                class="basis-1/2 flex flex-col justify-center border-b lg:my-12 lg:border-b-0 lg:border-r border-blue-light">
                <div class="flex flex-col gap-8 justify-center items-left p-8">
                    <h2 class="text-2xl font-crimson font-semibold lg:text-sans capitalize">
                    <a href="<?php echo base_url(); ?>services/<?php echo $mainservice; ?>">    <?php echo $subservice[0]->service_display_name; ?></a>
                    </h2>
                    <div class="font-outfit text-[20px] font-normal"><?php echo $subservice[0]->service_tagline; ?> </div>
                    <div class="basis-1/3 flex justify-left items-center">
                        <a href="https://calendly.com/waterandshark" target="_blank"
                            class="text-[16px] font-normal text-base bg-black text-white flex gap-6 items-left py-4 px-12 transition-all duration-300 hover:scale-110 hover:shadow-xl hover:rounded-lg">Schedule a Consultation <img src="<?php echo base_url(); ?>assets/icons/right-arrow-white.svg" class="w-6" /></a>
                    </div>
                </div>
            </div>

            <ul class="basis-1/2 grid grid-cols-1 lg:grid-cols-2 px-16 gap-4 list-disc lg:py-16 content-center capitalize font-outfit">
                <?php foreach ($subservice as $subservicekey=>$subservice) {?>
                <li> <a href="<?php echo base_url(); ?>services/<?php echo $mainservice; ?>/<?php echo $subservice->sub_service;?>"><?php echo $subservice->sub_service_display_name; ?></a></li>
                <?php } ?>
            </ul>
        </section>
        <?php } ?>
        
    </div>

    <!-- Contact us -->
    <div class="hidden lg:flex m-16 bg-blue-dark text-white">
        <div class="basis-1/3 flex flex-col justify-center pl-16">
            <div class="font-crimson font-semibold text-2xl">Contact us today for personalised accounting and legal
                solutions</div>
            <div class="font-outfit font-normal text-sm mt-4">Serving clients across 4 continents</div>
        </div>
        <img src="<?php echo base_url(); ?>assets/images/white-side-design.svg" class="h-80 mt-[-2rem] ml-[-10rem] basis-1/3" />
        <div class="basis-1/3 flex justify-center items-center">
            <a href="https://calendly.com/waterandshark" target="_blank"
                class="font-outfit font-normal text-base bg-black text-white flex gap-6 items-center py-4 px-12 transition-all duration-300 hover:scale-110 hover:shadow-xl hover:rounded-lg">Schedule a Consultation <img src="<?php echo base_url(); ?>assets/icons/right-arrow-white.svg" class="w-6" /></a>
        </div>
    </div>


    <!--================FOOTER =================-->
    <?php include_once ('footer.php') ?>
    <?php include_once ('bottomlink.php') ?>

    <!--================FOOTER END =================-->
</body>

</html>