<!DOCTYPE html>
<html lang="en">

<head>
    <title><?php echo $selectedmainservice[array_key_first($selectedmainservice)][0]->title; ?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="title" content="<?php echo $selectedmainservice[array_key_first($selectedmainservice)][0]->meta_title; ?>">
    <meta name="description" content=<?php echo $selectedmainservice[array_key_first($selectedmainservice)][0]->meta_description; ?>">
    <meta name="robots" content="<?php echo $selectedmainservice[array_key_first($selectedmainservice)][0]->meta_keywords; ?>" />
    <meta name="keywords" content="" />
    <link rel="canonical" href="<?php echo base_url(); ?>services/<?php echo array_key_first($selectedmainservice); ?>" />

    <?php include_once('headlink.php') ?>
</head>

<?php include_once('tawk.php') ?>

<body>

    <div class="lg:sticky top-0 bg-blue-light text-white z-[60]">
        <?php include_once('header-light.php') ?>

        <!-- INDEX -->
    </div>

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
            <button class="flex gap-2 items-center font-outfit font-normal text-xs text-black capitalize">
                <?php echo $selectedmainservice[array_key_first($selectedmainservice)][0]->service_display_name; ?>
            </button>
        </a>

    </div>

    <!-- Banner -->
    <div class="bg-gradient-to-b from-blue-light to-blue-dark text-white px-4 flex flex-col gap-12 mb-16 lg:flex-row lg:justify-between lg:pl-16 lg:pr-0">
        <div class="lg:flex lg:flex-col lg:justify-center lg:gap-12">
            <h1 class="font-crimson font-semibold text-2xl pt-20 lg:text-3xl capitalize">
                <?php echo $selectedmainservice[array_key_first($selectedmainservice)][0]->service_display_name; ?>
            </h1>
            <div class="font-outfit font-normal text-base lg:pb-16">
                <?php echo $selectedmainservice[array_key_first($selectedmainservice)][0]->service_short_text; ?>
            </div>
        </div>
        <img src="<?php echo base_url(); ?>assets/<?php echo $selectedmainservice[array_key_first($selectedmainservice)][0]->image ?>" class="mb-[-4rem] lg:h-[60vh] lg:mt-20" alt="" />
    </div>

    <div class="font-outfit font-normal text-xs mx-4 pt-8 lg:text-base lg:mx-40 lg:pt-16">
        <?php echo $selectedmainservice[array_key_first($selectedmainservice)][0]->service_intro; ?>
    </div>

    <!-- Solutions -->
    <div class="font-crimson font-semibold text-2xl mt-12 mx-4 lg:mt-24 lg:mx-16">Our Solution Includes</div>
    <div class="m-4 border-t border-black lg:mx-16"></div>

    <div class="grid grid-cols-1 gap-4 m-4 lg:mx-16 lg:grid-cols-3">
        <?php foreach ($selectedmainservice[array_key_first($selectedmainservice)] as $subservice) { ?>
            <div class="h-80">
                <a href="<?php echo base_url(); ?>services/<?php echo array_key_first($selectedmainservice); ?>/<?php echo $subservice->sub_service ?>" class="block h-full">
                    <div class="border border-black/20 p-4 flex flex-col justify-between h-full">
                        <div>
                            <h2 class="font-outfit font-semibold text-base capitalize mb-4">
                                <?php echo $subservice->sub_service_display_name; ?>
                            </h2>
                            <h3 class="font-outfit font-normal text-sm">
                                <?php echo $subservice->sub_service_short_text; ?>
                            </h3>
                        </div>
                        <div class="flex justify-end w-full transform translate-x-4 translate-y-4">
                            <div class="h-8 w-8 bg-blue-light"></div>
                        </div>
                    </div>
                </a>
            </div>
        <?php } ?>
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


    <!-- Recommended blogs -->
    <?php foreach ($selectedmainservice as $mainservice => $subservice) {
        if ($subservice[0]->blogs) { ?>
            <div class="mt-12 mb-8 px-4 lg:px-16">
                <div class="mb-8 font-crimson font-semibold text-2xl">Recommended Blogs</div>

                <div class="flex flex-col gap-4 lg:flex-row lg:flex-wrap lg:gap-0 ">
                    <?php foreach ($subservice[0]->blogs as $blogview4) { ?>
                        <?php $day = date("d", strtotime($blogview4->created));
                        $month = date("F", strtotime($blogview4->created));
                        $year = date("Y", strtotime($blogview4->created));
                        ?>
                        <div class="lg:pr-4 lg:pb-4 lg:basis-1/3">
                            <div class="flex border border-black/15 p-4 flex flex-col gap-6">
                                <img src="<?php echo base_url() . 'assets/img/blog/' . $blogview4->blogid . '/' . $blogview4->thumbimg; ?>" alt="" />
                                <h1 class="font-outfit font-bold text-sm"><?php echo $blogview4->title; ?></h1>
                                <span class="font-outfit font-light text-sm cut"><?php echo $blogview4->short; ?></span>
                                <div class="border-t border-black/15"></div>
                                <div class="flex justify-between items-center">
                                    <div class="font-outfit font-bold text-sm"><?php echo $month . ' ' . $day . ', ' . $year; ?></div>
                                    <a href="<?php echo base_url() ?>blog/<?php echo $blogview4->link; ?>">
                                        <button class="border text-blue-light border-blue-light py-4 px-6 font-outfit font-semibold text-sm transition-all duration-300 hover:bg-blue-light hover:text-white hover:rounded-lg hover:shadow-xl group">Read full blog <img src="<?php echo base_url() ?>assets/icons/right-arrow.svg" class="w-2 ml-2 inline group-hover:[filter:brightness(0)_saturate(100%)_invert(100%)_sepia(0%)_saturate(7500%)_hue-rotate(168deg)_brightness(103%)_contrast(103%)]" alt="" /></button>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>

    <?php }
    } ?>

    <!-- View More -->
    <?php foreach ($selectedmainservice as $mainservice => $subservice) {
        if ($subservice[0]->blogs) { ?>
            <div class="hidden lg:flex items-center justify-center my-10">
                <a href="<?php echo base_url() ?>blogs">
                    <button class="border border-black px-10 py-4 transition-all duration-300 hover:scale-110 hover:shadow-xl hover: rounded-lg">View More</button>
                </a>
            </div>

    <?php }
    } ?>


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
    <?php include_once('footer.php') ?>
    <?php include_once('bottomlink.php') ?>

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