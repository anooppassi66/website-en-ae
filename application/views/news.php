<!DOCTYPE html>
<html lang="en">

<head>
    <title>News and Events - Waterandshark Business Setup Consultant.</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="title" content="News and Events - Waterandshark  Business Setup Consultant.">
    <meta name="description"
        content="Waterandshark participates in various events and news related to company formation in overseas ">
    <meta name="robots" content="" />
    <meta name="keywords" content="" />
    <link rel="canonical" href="<?php echo base_url(); ?>news" />
    <?php include_once ('headlink.php') ?>

</head>
<?php include_once ('tawk.php') ?>

<body>

<div
    class="lg:sticky top-0 bg-blue-light text-white z-[60]">
    <?php include_once ('header-light.php') ?>

        <!-- INDEX -->
    </div>

    <!-- Banner -->
    <div class="text-center mx-4 items-center my-12 flex flex-col gap-8 lg:mx-16 lg:gap-12">
        <h1 class="font-crimson font-semibold text-2.5xl lg:text-4xl">
            News
        </h1>
        <h2 class="font-outright font-normal text-sm text-gray-300 text-center lg:text-base">Get the latest updates on
            where we were featured!</h2>
    </div>

    <div class="mx-4 overflow-hidden flex flex-col gap-4 lg:mx-16">
        <h2 class="font-crimson font-semibold text-base lg:text-2xl">Latest update</h2>
        <div class="flex flex-col lg:flex-row lg:gap-8">
            <?php
            foreach ($newsall->result() as $ind => $row) {
                if ($ind < 3) {
                    ?>
                    <!-- Latest Update -->
                    <?php if ($ind == 0) { ?>
                        <div class="flex flex-col lg:max-w-[40vw]">

                            <div class="w-[calc(100%+20rem)] lg:w-auto">
                                <?php 
                                if($row->is_global == 1){
                                    ?>
                                    <img src="https://www.waterandshark.com/assets/img/news/<?php echo $row->newsid; ?>/<?php echo $row->thumbimg; ?>"
                                    alt="" class="w-[100%]" />
                                    <?php
                                }
                                else{
                                ?>
                                <img src="<?php echo base_url() . 'assets/img/news/' . $row->newsid . '/' . $row->thumbimg; ?>"
                                    alt="" class="w-[100%]" />
                                <?php 
                                }
                                ?>
                            </div>
                            <div class="bg-blue-light p-6 text-white flex flex-col gap-4">
                                <h2 class="font-crimson font-semibold text-sm">
                                    <?php echo $row->title; ?>
                                </h2>

                                <?php if ($row->link != '') {
                                    echo '
                                    <a target="_blank" href="' . $row->link . '">
                                    <button
                            class="self-end border border-white py-2 px-4 flex items-center gap-4 w-fit transition-all duration-300 hover:scale-110 hover:bg-white hover:text-black group">
                            <span class="font-outfit font-semibold text-xs">View full story</span>
                            <img src="<?php echo base_url(); ?>assets/icons/right-arrow-white.svg"
                                class="w-4 group-hover:[filter:brightness(0)_saturate(100%)_invert(0%)_sepia(82%)_saturate(7428%)_hue-rotate(243deg)_brightness(82%)_contrast(115%)]"
                                alt="" />
                        </button></a>';
                                } else {
                                    echo '';
                                }
                                ?>

                            </div>
                        </div>
                    <?php } else { ?>
                        <!-- Stories -->
                        <?php if ($ind == 1) { ?>
                            <div class="flex gap-4 overflow-x-auto mt-4 lg:mt-0 flex-[2]">
                            <?php } ?>
                            <div class="flex flex-shrink-0 flex-col w-[60vw] border border-black/15 lg:w-fit lg:flex-shrink">

                            <?php 
                                if($row->is_global == 1){
                                    ?>
                                    <img src="https://www.waterandshark.com/assets/img/news/<?php echo $row->newsid; ?>/<?php echo $row->thumbimg; ?>"
                                    alt="" class="w-[60vw]" />
                                    <?php
                                }
                                else{
                                ?>
                                <img src="<?php echo base_url() . 'assets/img/news/' . $row->newsid . '/' . $row->thumbimg; ?>"
                                    alt="" class="w-[60vw]" />
                            <?php 
                                }
                            ?>
                                <div class="bg-blue-light h-4"></div>
                                <div class="flex flex-col h-full justify-between gap-8 m-4 lg:m-6">
                                    <h2 class="font-crimson font-bold text-sm lg:text-base">
                                        <?php echo $row->title; ?>
                                    </h2>
                                    <?php if ($row->link != '') {
                                        echo '
                                    <a target="_blank" href="' . $row->link . '">
                                <button
                                    class="border border-black py-2 px-4 flex items-center gap-4 w-fit lg:self-end group hover:border-blue-light hover:shadow-xl hover:rounded-lg transition-all duration-300 hover:scale-110 hover:bg-blue-light hover:text-white">
                                    <span class="font-outfit font-semibold text-xs">View full story</span>
                                    <img src="<?php echo base_url(); ?>assets/icons/right-arrow-black.svg"
                                        class="w-4 group-hover:[filter:brightness(0)_saturate(100%)_invert(100%)_sepia(0%)_saturate(7500%)_hue-rotate(168deg)_brightness(103%)_contrast(103%)]"
                                        alt="" />
                                </button></a>';
                                    } else {
                                        echo '';
                                    }
                                    ?>
                                </div>
                            </div>



                        <?php } ?>
                    <?php } ?>
                    <?php if ($ind == 2) { ?>
                    </div>
                <?php }
            } ?>
        </div>

    </div>




    <div class="flex flex-col gap-8 mt-8 mx-4 lg:mx-16 mb-8">
        <?php
        foreach ($newsall->result() as $ind => $row) {
            if ($ind >= 3) {
                ?>
                <div class="flex flex-col lg:flex-row">
                    <?php 
                    if($row->is_global == 1){
                        ?>
                        <img src="https://www.waterandshark.com/assets/img/news/<?php echo $row->newsid; ?>/<?php echo $row->thumbimg; ?>"
                        alt="" class="w-96 lg:basis-1/3 border border-black/15 border-r-0" />
                        <?php
                    }
                    else{
                    ?>
                    <img src="<?php echo base_url() . 'assets/img/news/' . $row->newsid . '/' . $row->thumbimg; ?>"
                        alt="" class="w-96 lg:basis-1/3 border border-black/15 border-r-0" />
                    <?php 
                    }
                    ?>
                    <div class="flex border border-black/15 lg:flex-row lg:basis-2/3 ">
                        <div class="bg-blue-light min-w-6"></div>
                        <div class="p-6 flex flex-col gap-6 justify-around">
                            <h2 class="font-crimson font-bold text-base">
                                <?php echo $row->title; ?>
                            </h2>
                            <h3 class="font-outfit font-normal text-xs text-gray-500 lg:text-sm">
                                <?php echo $row->content; ?>
                            </h3>
                            <div class="flex flex-col gap-6 lg:flex-row lg:justify-between">
                                <!-- <h3 class="font-outfit font-medium text-sm text-gray-500 lg:text-sm">Jul 24, 2023</h3> -->
                                <?php if ($row->link != '') {
                                    echo '
                                    <a target="_blank" href="' . $row->link . '"
                            class="flex gap-4 py-2 px-8 group rounded-lg hover:shadow-xl transition-all duration-300 hover:scale-110 hover:bg-blue-light hover:text-white">
                            <span class="font-outfit font-semibold text-xs">View full story</span>
                            <img src="<?php echo base_url(); ?>assets/icons/right-arrow-black.svg"
                                class="w-4 group-hover:[filter:brightness(0)_saturate(100%)_invert(100%)_sepia(0%)_saturate(7500%)_hue-rotate(168deg)_brightness(103%)_contrast(103%)]"
                                alt="" /></a>';
                                } ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php }
        } ?>
    </div>




    <!--================FOOTER =================-->
    <?php include_once ('footer.php') ?>


    <!--================FOOTER END =================-->
    <?php include_once ('bottomlink.php') ?>

</body>

</html>