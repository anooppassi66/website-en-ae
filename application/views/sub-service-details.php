<!DOCTYPE html>
<html lang="en">

<head>
    <title><?php echo $selectedsubservice[0]->title; ?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="title" content="<?php echo $selectedsubservice[0]->meta_title; ?>">
    <meta name="description"
        content="<?php echo $selectedsubservice[0]->meta_description; ?>">
    <meta name="robots" content="" />
    <meta name="keywords" content="<?php echo $selectedsubservice[0]->meta_keywords; ?>" />
    <link rel="canonical" href="<?php echo base_url(); ?>services/<?php echo array_key_first($selectedmainservice); ?>/<?php echo $selectedsubservice[0]->sub_service; ?>" />
    <?php include_once ('headlink.php') ?>
    <style>
        .menu-active {
            color: #2151ff;
        }
    </style>
</head>

<?php include_once ('tawk.php') ?>

<body>
<div
    class="lg:sticky top-0 bg-blue-light text-white z-[60]">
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
            <button class="flex gap-2 items-center font-outfit font-normal text-xs text-gray-500">Services</button>
        </a>
        <img src="<?php echo base_url(); ?>assets/icons/back-arrow-gray.svg" alt="Back" />
        <a href="<?php echo base_url(); ?>services/<?php echo array_key_first($selectedmainservice); ?>">
            <button class="flex gap-2 items-center font-outfit font-normal text-xs text-gray-500 capitalize">
            <?php echo $selectedmainservice[array_key_first($selectedmainservice)][0]->service_display_name; ?>
            </button>
        </a>
        <img src="<?php echo base_url(); ?>assets/icons/back-arrow-black.svg" alt="Back" />
        <a
            href="<?php echo base_url(); ?>services/<?php echo array_key_first($selectedmainservice); ?>/<?php echo $selectedsubservice[0]->sub_service; ?>">
            <button class="flex gap-2 items-center font-outfit font-normal text-xs text-black capitalize">
                <?php echo $selectedsubservice[0]->sub_service_display_name; ?>
            </button>
        </a>
    </div>
    <!-- Banner -->
    <div
        class="bg-gradient-to-b from-blue-light to-blue-dark text-white px-4 flex flex-col gap-12 mb-16 lg:flex-row lg:justify-between lg:pl-16 lg:pr-0 lg:mb-0">
        <div class="lg:flex lg:flex-col lg:justify-center lg:gap-12">
            <!-- <div class="font-outfit font-semibold text-sm uppercase hidden lg:block">
            <?php echo $selectedmainservice[array_key_first($selectedmainservice)][0]->service_display_name; ?>
            </div> -->
            <div class="font-crimson text-2.5xl pt-20 lg:text-4xl lg:pt-0 capitalize">
                <?php echo  $selectedsubservice[0]->sub_service_display_name; ?>
            </div>
            <div class="font-outfit font-normal text-sm lg:text-base"><?php echo $selectedsubservice[0]->sub_service_tagline; ?></div>
        </div>
        <?php foreach(explode("|", $selectedsubservice[0]->image) as $image1){;?>
        <img src="<?php echo base_url(); ?>assets/<?php echo $image1; ?>"
            class="mb-[-4rem] lg:h-[60vh] lg:mt-20" alt="" />
        <?php }; ?>
        <!-- <img src="<?php echo base_url(); ?>assets/images/home-header-1.jpeg"
            class="mb-[-4rem] lg:mb-12 lg:mr-16 lg:h-[60vh] lg:mt-20" alt="" /> -->
    </div>

    <div class="flex-col gap-12 mx-4 lg:mx-16 lg:flex-row-reverse lg:gap-16 lg:my-24 items-start">
        <!-- Menu -->
        <!-- <div class="pt-12 basis-1/4 w-full lg:pt-0 capitalize">
            <?php foreach ($allservices as $mainservice2 => $subservice2) { ?>
                <div class="item" id="<?php echo $mainservice2; ?>">
                    <div onclick="toggleAccordion('<?php echo $mainservice2; ?>')"
                        class="header px-6 py-3 bg-blue-light text-white font-crimson font-semibold text-xl flex justify-between cursor-pointer border-b border-white/10">
                        <span><a href="<?php echo base_url(); ?>services/<?php echo $mainservice2; ?>">
                                <?php echo $subservice2[0]->service_display_name; ?>
                            </a></span>
                        <img data-icon="<?php echo $mainservice2; ?>"
                            src="<?php echo base_url(); ?>assets/icons/line-arrow.svg" alt="" class="<?php  echo $mainservice2 == array_key_first($selectedmainservice) ? "rotate-180":""; ?>" />
                    </div>

                    <div accordian-data-content="<?php echo $mainservice2; ?>"
                        class="content bg-gray-100 transition-all duration-300 <?php  echo $mainservice2 == array_key_first($selectedmainservice) ? "max-h-80 overflow-auto":"max-h-0 overflow-hidden"; ?>">
                        <ul class="flex flex-col gap-4 p-6 font-outfit font-normal text-base">
                            <?php foreach ($subservice2 as $subservicekey => $subservice3) { ?>
                                <li <?php if($selectedsubservice[0]->sub_service == $subservice3->sub_service){echo "class='menu-active'";}; ?>> <a
                                        href="<?php echo base_url(); ?>services/<?php echo $mainservice2; ?>/<?php echo $subservice3->sub_service; ?>">
                                        <?php echo $subservice3->sub_service_display_name; ?>
                                    </a></li>
                            <?php } ?>
                        </ul>
                    </div>
                </div>
            <?php } ?>
            
        </div> -->

        <div class="flex flex-col gap-12 basis-3/4">
            <!-- Introduction -->
            <div class="flex flex-col gap-6">
                <div class="font-crimson font-semibold text-2xl">Introduction</div>
                <div class="border-t border-black/10"></div>

                <div class="font-outfit font-normal text-[20px]">
                    <?php echo $selectedsubservice[0]->sub_service_intro; ?>
                </div>
            </div>

            <!-- Solution -->
            <div class="flex flex-col gap-6">
                <div class="font-crimson font-semibold text-2xl">Our Solutions</div>
                <div class="border-t border-black/10"></div>

                <div class="font-outfit font-normal text-[20px]">
                    <ul class="list-disc p-4">
                    <?php 
                            foreach(explode("|",$selectedsubservice[0]->sub_service_solutions)  as $listitem) {; ?>
                        <li><?php echo $listitem; ?></li>
                        <?php }; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>


  <!-- Contact Section -->
  <?php include_once('contact-section.php') ?>

    <!-- Social -->
    <div class="bg-black py-8 flex justify-center gap-8 lg:hidden">
        <img src="<?php echo base_url(); ?>assets/logos/twitter-blue.svg" alt="" />
        <img src="<?php echo base_url(); ?>assets/logos/linkedin-blue.svg" alt="" />
        <img src="<?php echo base_url(); ?>assets/logos/facebook-blue.svg" alt="" />
        <img src="<?php echo base_url(); ?>assets/logos/link-blue.svg" alt="" />
    </div>

 <!-- Modal with translucent background -->
 <div id="legal-disclaimer" class="z-30 p-4 fixed inset-0 bg-black bg-opacity-50 overflow-auto hidden w-full h-full flex justify-center items-center" aria-role="modal">
        <div class="max-h-[80%] p-4 bg-white p-4 lg:p-8 rounded-lg  lg:max-w-[60%] overflow-auto" style="contain:content;">
            
            <div class="relative flex flex-col">

                <div class="font-outfit font-normal text-xs px-4 py-2 h-full lg:max-h-none item-center justify-center lg:flex-col lg:h-[22rem] lg:bg-white ">
                <p>
                By clicking on “Agree/Accept” you acknowledge and confirm that you are seeking information about Water & Shark Legal which include the member firms of Water & Shark on your own accord and there was no solicitation, advertisement or inducement by members of Water & Shark. The information provided on the website is merely informational and should not be construed as solicitation. Furthermore, since the intricacies and the factual background of each case differ from one another, none of the information shall be construed as legal advice, in case a person acts relying on any information on this website, Water & Shark International Inc or any of the member firms of Water & Shark, shall not be liable for the consequences thereof.
                </p>
                </div>

                <div aria-role="cancel" style="cursor:pointer;" class="px-4">
                    Accept
                </div>
            </div>
        </div>
    </div>

    <!--================FOOTER =================-->
    <?php include_once ('footer.php') ?>
    <?php include_once ('bottomlink.php') ?>

    <!--================FOOTER END =================-->

    <script>
        if (!localStorage.getItem("legal-seen") && <?php if (array_key_first($selectedmainservice) == 'legal') {
            echo "true";
        } else {
            echo "false";
        }; ?>) {
            showModal('legal-disclaimer')
            // SHOW popup

            localStorage.setItem("legal-seen", "true");
        }
    </script>
</body>

</html>