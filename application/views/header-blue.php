<!--================Header Menu Area =================-->
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-XG2CY53F70"></script>
<script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
        dataLayer.push(arguments);
    }
    gtag('js', new Date());
    gtag('config', 'G-XG2CY53F70');

    function toggleDropdown(id) {
        var dropdown = document.getElementById(id);
        dropdown.classList.toggle('hidden');
    }

    function locations(event, locationId) {
        var tabcontent = document.getElementsByClassName('tabcontent2');
        for (var i = 0; i < tabcontent.length; i++) {
            tabcontent[i].style.display = 'none';
        }
        document.getElementById(locationId).style.display = 'block';
    }



    let lastScrollTop = 0;
    const header = document.querySelector('.lg\\:sticky');

    window.addEventListener('scroll', function () {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        
        if (scrollTop > lastScrollTop && scrollTop > 80) {
            // Scroll down and scrolled more than 80 pixels
            header.classList.add('header-hidden');
            header.classList.remove('header-shown');
        } else if (scrollTop < lastScrollTop) {
            // Scroll up
            header.classList.remove('header-hidden');
            header.classList.add('header-shown');
        }
        
        lastScrollTop = scrollTop;
    });
</script>


<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-XSBT0GEHVM"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-XSBT0GEHVM');
</script>

<script id="vtag-ai-js" async src="https://r2.leadsy.ai/tag.js" data-pid="1oRFDwyfmGfnRBhUw" data-version="062024"></script>

<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-5QH836T5');</script>

<script id="vtag-ai-js" async src="https://r2.leadsy.ai/tag.js" data-pid="1oRFDwyfmGfnRBhUw" data-version="062024"></script>

<style type="text/css">
    .active {
        background-color: #f7f7fb;
        color: #0430d1;
    }

    .active-menu {
        background-color: #0430d0;
        color: #f7f7fb;
    }

    #locations-dropdown a[href*="asia-pacific"],
    #locations-dropdown a[href*="europe-middle-east-and-africa"],
    #locations-dropdown a[href*="america"] {
        font-size: 1.2rem;
    }

    .header-hidden {
        transform: translateY(-160px);
        transition: transform 0.3s ease-in-out;
    }

    .header-shown {
        transform: translateY(0px);
        transition: transform 0.3s ease-in-out;
    }
</style>
<?php $blogviewnav = $fetchnavblog->result()[0]; ?>
<?php $blogviewnav2 = $fetchnavblog->result()[1]; ?>
<div id="backdrop" class="bg-black/40 h-screen w-screen z-20 fixed hidden"></div>
<!-- Desktop Search Header -->
<div class="lg:sticky top-0 bg-[#002ccc] text-white z-[60]">
    <header class="flex flex-col lg:flex-row justify-between p-4 lg:px-16 items-center border-b border-white/15">
        <div class="flex justify-between w-full lg:w-auto items-center">
            <a href="<?php echo base_url(); ?>">
                <img src="<?php echo base_url(); ?>assets/logos/W&S White.png" class="w-14 lg:w-28" alt="Water and Shark logo" />
            </a>
            <div class="md:hidden">
                <button type="menu" id="menu-trigger" aria-expanded="true" aria-haspopup="true">
                    <img src="<?php echo base_url(); ?>assets/icons/hamburger.svg" alt="Menu" data-dropdown-toggle="menu" class="" />
                </button>
            </div>
        </div>
        
        <nav class="hidden lg:flex items-center ml-8 justify-between flex-grow">
            <ul class="flex gap-8">
                <li>
                    <div onclick="location.href='<?php echo base_url(); ?>about'" class="hover:font-bold group" id="about-desktop">
                        <button class="py-2 px-3 transition-all duration-300 hover:bg-gray-150 hover:text-blue-750 rounded-lg hover:shadow-md hover:scale-110 group-hover:bg-gray-150 group-hover:text-blue-750 group-hover:shadow-md group-hover:scale-110 <?php echo $title == 'about' ? 'active' : '' ?>">About</button>
                        <div class="pt-0 bg-transparent hidden group-hover:block absolute ml-[-3rem]">
                            <div class="ml-2 -mb-[1px] inline-block overflow-hidden w-64"> <!-- ← triangle container -->
                                <!-- triangle ↓ -->
                                <div
                                    class="h-6 w-6 ml-14 origin-bottom-left rotate-45 transform border border-black/15 bg-white">
                                </div>
                            </div>
                            <div data-id="about-desktop"
                                class="bg-white flex text-black rounded-3xl shadow-lg z-50 border border-black/15 -mt-2">
                                <div class="cursor-default p-12 gap-24 flex">
                                    <div class="flex flex-col gap-10 w-64">
                                        <h2 class="font-sans font-bold text-base text-purple-200">About</h2>
                                        <div
                                            class="flex flex-col gap-8 font-sans font-normal text-sm text-purple-100">

                                            <a href="<?php echo base_url(); ?>about/who-we-are-our-journey">
                                                <h3
                                                    class="cursor-pointer hover:underline hover:scale-105 transition-all duration-300">
                                                    Who We Are : Our Journey</h3>
                                            </a>
                                            <a href="<?php echo base_url(); ?>about/purpose-vision-values">
                                                <h3
                                                    class="cursor-pointer hover:underline hover:scale-105 transition-all duration-300">
                                                    Mission, Purpose, Vision & Values</h3>
                                            </a>
                                            <a href="<?php echo base_url(); ?>about/our-founder">
                                                <h3
                                                    class="cursor-pointer hover:underline hover:scale-105 transition-all duration-300">
                                                    Our Founder</h3>
                                            </a>
                                            <a href="<?php echo base_url(); ?>about/our-people">
                                                <h3
                                                    class="cursor-pointer hover:underline hover:scale-105 transition-all duration-300">
                                                    Key People</h3>
                                            </a>
                                            <a href="<?php echo base_url(); ?>about/become-our-member-firm">
                                                <h3
                                                    class="cursor-pointer hover:underline hover:scale-105 transition-all duration-300">
                                                    Become Our Member Firm</h3>
                                            </a>
                                        </div>
                                    </div>
                                </div>




                                <div
                                    class="bg-gray-150 p-12 rounded-r-3xl text-blue-750 font-sans flex flex-col gap-10">
                                    <!-- <h2 class="font-bold text-base">Check out our blogs</h2> -->
                                    <div class="flex flex-col gap-12">
                                        <?php foreach ($fetchnavnews->result() as $row) { ?>
                                            <div class="flex flex-col gap-4 items-start">
                                                <?php 
                                                if($row->is_global == 1){
                                                    ?>
                                                    <img src="https://www.waterandshark.com/assets/img/news/<?php echo $row->newsid; ?>/<?php echo $row->thumbimg; ?>"
                                                    alt="" class="object-contain h-24" alt="<?php echo $row->thumbimg; ?>" />
                                                    <?php
                                                }
                                                else{
                                                ?>
                                                <img src="<?php echo base_url() . 'assets/img/news/' . $row->newsid . '/' . $row->thumbimg; ?>"
                                                    alt="" class="object-contain h-24" alt="<?php echo $row->thumbimg; ?>" />
                                                <?php 
                                                }
                                                ?>
                                                <a href="<?php echo $row->link; ?>"><span
                                                        class="flex gap-4 align-center font-sans font-bold text-sm text-blue-150  "><span
                                                            class="truncate w-80 text-ellipsis"><?php echo $row->title; ?></span>
                                                        <img src="<?php echo base_url(); ?>assets/icons/right-arrow.svg"
                                                            class="w-6" alt="" /></span></a>
                                                <span
                                                    class="font-sans font-normal text-purple-100 text-sm truncate w-80"><?php echo $row->content; ?></span>
                                            </div>
                                        <?php } ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>
                <li>
                    <div onclick="location.href='<?php echo base_url(); ?>services'" class="hover:font-bold group" id="services-desktop">
                        <button class="py-2 px-3 transition-all duration-300 group-hover:bg-gray-150 group-hover:text-blue-750 rounded-lg group-hover:shadow-md relative group-hover:scale-110 <?php echo $title == 'services' ? 'active' : '' ?>">Services</button>
                        <div class="pt-0 bg-transparent hidden group-hover:block absolute ml-[-3rem]">
                            <div class="ml-2 -mb-[1px] inline-block overflow-hidden w-64"> <!-- ← triangle container -->
                                <!-- triangle ↓ -->
                                <div
                                    class="h-6 w-6 ml-14 origin-bottom-left rotate-45 transform border border-black/15 bg-white">
                                </div>
                            </div>
                            <div data-id="services-desktop"
                                class="bg-white flex text-black rounded-3xl shadow-lg z-50 border border-black/15 -mt-2">
                                <div class="cursor-default p-12 gap-24 flex">
                                    <div class="flex flex-col gap-10 w-64">
                                        <h2 class="font-sans font-bold text-base text-purple-200">Services</h2>
                                        <div
                                            class="flex flex-col gap-8 font-sans font-normal text-sm text-purple-100">
                                            <?php foreach ($fetchnavmainservices as $mainservice => $subservice) { ?>
                                                <a href="<?php echo base_url(); ?>services/<?php echo $mainservice; ?>">
                                                    <h3 onmouseover="showSubmenu(event, '<?php echo $mainservice; ?>')"
                                                        class="cursor-pointer hover:underline hover:scale-105 transition-all duration-300">
                                                        <?php echo $subservice[0]->service_display_name; ?>
                                                    </h3>
                                                </a>
                                            <?php } ?>
                                        </div>
                                    </div>

                                    <?php foreach ($fetchnavmainservices as $mainservice => $subservice) { ?>
                                        <div class="flex flex-col gap-10 w-64
                                        <?php if ($mainservice !== array_key_first($fetchnavmainservices)) {
                                            echo 'hidden';
                                        } ?>
                                        " data-submenu="<?php echo $mainservice; ?>">
                                            <h2 class="font-sans font-bold text-base text-purple-200">
                                                <?php echo $subservice[0]->service_display_name; ?>
                                            </h2>
                                            <div class="flex flex-col gap-4 font-sans font-normal text-sm text-purple-100">

                                                <?php $counter = 0; ?>
                                                <?php foreach ($subservice as $subservicekey => $subservice) {
                                                    $counter++;
                                                    if ($counter < 8) { ?>
                                                        <a
                                                            href="<?php echo base_url(); ?>services/<?php echo $mainservice; ?>/<?php echo $subservice->sub_service; ?>">
                                                            <h3
                                                                class="cursor-pointer hover:underline hover:scale-105 transition-all duration-300">
                                                                <?php echo $subservice->sub_service_display_name; ?>
                                                            </h3>
                                                        </a>
                                                    <?php }
                                                } ?>
                                                <a href="<?php echo base_url(); ?>services/<?php echo $mainservice; ?>">
                                                    <h3
                                                        class="cursor-pointer hover:underline hover:scale-105 transition-all duration-300 text-blue-150">
                                                        <i>View More</i>
                                                    </h3>
                                                </a>
                                            </div>
                                        </div>
                                    <?php } ?>

                                </div>

                                <?php foreach ($fetchnavmainservices as $mainservice => $subservice) {
                                    if ($subservice[0]->blogs) { ?>
                                        <div class="bg-gray-150 p-12 rounded-r-3xl text-blue-750 font-sans flex flex-col gap-10 
                                        
                                        <?php if ($mainservice !== array_key_first($fetchnavmainservices)) {
                                            echo 'hidden';
                                        } ?>
                                        
                                        " data-submenu="<?php echo $mainservice; ?>">
                                            <h2 class="font-bold text-base">Check out our blogs</h2>
                                            <div class="flex flex-col gap-12">
                                                <?php foreach ($subservice[0]->blogs as $blogview3) { ?>
                                                    <div class="flex flex-col gap-4">
                                                        <img src="<?php echo base_url() . 'assets/img/blog/' . $blogview3->blogid . '/' . $blogview3->coverimg; ?>"
                                                            class="w-64" alt="" />
                                                        <a href="<?php echo base_url() ?>blog/<?php echo $blogview3->link; ?>"><span
                                                                class="flex gap-4 align-center font-sans font-bold text-sm text-blue-150  "><span
                                                                    class="truncate w-80 text-ellipsis"><?php echo $blogview3->title; ?></span>
                                                                <img src="<?php echo base_url(); ?>assets/icons/right-arrow.svg"
                                                                    class="w-6" alt="" /></span></a>
                                                        <span
                                                            class="font-sans font-normal text-purple-100 text-sm truncate w-80"><?php echo $blogview3->short; ?></span>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </div>

                                    <?php }
                                } ?>
                            </div>
                        </div>
                    </div>
                </li>
                <li>
                    <a href="<?php echo base_url(); ?>industries" class="hover:font-bold" id="industries-desktop">
                        <button class="py-2 px-3 transition-all duration-300 hover:bg-gray-150 hover:text-blue-750 rounded-lg hover:shadow-md hover:scale-110 <?php echo $title == 'industries' ? 'active' : '' ?>">Industries</button>
                    </a>
                </li>
                <li>
                    <a href="<?php echo base_url(); ?>blogs" class="hover:font-bold" id="blogs-desktop">
                        <button class="py-2 px-3 transition-all duration-300 hover:bg-gray-150 hover:text-blue-750 rounded-lg hover:shadow-md hover:scale-110 <?php echo $title == 'blog' ? 'active' : '' ?>">Blogs</button>
                    </a>
                </li>
                <li>
                    <a href="<?php echo base_url(); ?>insights" class="hover:font-bold" id="insights-desktop">
                        <button class="py-2 px-3 transition-all duration-300 hover:bg-gray-150 hover:text-blue-750 rounded-lg hover:shadow-md hover:scale-110 <?php echo $title == 'insights' ? 'active' : '' ?>">Insights</button>
                    </a>
                </li>
                <li>
                    <a href="<?php echo base_url(); ?>careers" class="hover:font-bold" id="careers-desktop">
                        <button class="py-2 px-3 transition-all duration-300 hover:bg-gray-150 hover:text-blue-750 rounded-lg hover:shadow-md hover:scale-110 <?php echo $title == 'careers' ? 'active' : '' ?>">Careers</button>
                    </a>
                </li>
                <li>
                    <a href="<?php echo base_url(); ?>news" class="hover:font-bold" id="news-desktop">
                        <button class="py-2 px-3 transition-all duration-300 hover:bg-gray-150 hover:text-blue-750 rounded-lg hover:shadow-md hover:scale-110 <?php echo $title == 'news' ? 'active' : '' ?>">News</button>
                    </a>
                </li>
            </ul>
            
            <div class="flex items-center gap-8">
                <div class="group" id="locations-desktop">
                    <button class="py-2 px-3 transition-all duration-300 hover:bg-blue-light hover:text-white rounded-lg hover:shadow-md hover:scale-110 group-hover:shadow-md group-hover:scale-110 group-hover:bg-blue-light group-hover:text-white <?php echo $title == 'continents' ? 'active' : '' ?>">Locations</button>
                    <div class="pt-0 bg-transparent hidden group-hover:block absolute ml-[-32rem]">
                        <div class="ml-[32rem] -mb-[1px] inline-block overflow-hidden w-64">
                            <div class="h-6 w-6 ml-8 origin-bottom-left rotate-45 transform border border-black/15 bg-white"></div>
                        </div>
                        <div data-id="services-desktop" class="bg-white flex text-black rounded-3xl shadow-lg z-50 border border-black/15 -mt-2">
                            <div class="cursor-default  gap-0 flex place-content-evenly flex-1">
                                <div class="flex flex-col gap-4 w-64 p-4">
                                <h2 class="gap-12 font-sans font-bold text-base text-purple-200">
                                            Regions
                                        </h2>
                                    <div class="flex flex-col gap-8 font-sans font-normal text-sm text-purple-100">
                                        <?php
                                        $parsedUrl = parse_url(base_url());
                                        $parsed_base_url = $parsedUrl['scheme'] . "://" . $parsedUrl['host']."/";
                                        
                                        $continents = [
                                            'Global' => [],
                                            'Asia Pacific' => ['Australia', 'India', 'Hong Kong', 'Singapore'],
                                            'Europe, Middle East & Africa' => ['Africa', 'UAE', 'UK', 'Qatar', 'Egypt', 'KSA'],
                                            'America' => ['Canada', 'USA']
                                        ];
                                        $continentLinks = [
                                            'Global' => "javascript:sessionStorage.setItem('global', 'true'); window.location.href='".$parsed_base_url."'",
                                            'Asia Pacific' => 'javascript:void(0)',
                                            'Europe, Middle East & Africa' => 'javascript:void(0)',
                                            'America' => 'javascript:void(0)'
                                        ];

                                        foreach ($continents as $continent => $countries) { ?>
                                            <a href="<?php echo $continentLinks[$continent]; ?>">
                                                <h3 onmouseover="showSubmenu2(event, '<?php echo strtolower(str_replace(' ', '-', $continent)); ?>')"
                                                    class="cursor-pointer hover:underline hover:scale-105 transition-all duration-300">
                                                    <?php echo $continent; ?>
                                                </h3>
                                            </a>
                                        <?php } ?>
                                    </div>
                                </div>

                                <?php
                                $countryLinks = [
                                    'Australia' => 'en-au',
                                    'India' => 'en-in',
                                    'Hong Kong' => 'en-hk',
                                    'Singapore' => 'en-sg',
                                    'Africa' => 'en-za',
                                    'UAE' => 'en-ae',
                                    'UK' => 'en-gb',
                                    'Qatar' => 'en-qa',
                                    'Egypt' => 'en-eg',
                                    'KSA' => 'en-sa',
                                    'Canada' => 'en-ca',
                                    'USA' => 'en-us'
                                ];
                                $countryLinks1 = [
                                    'Australia' => '',
                                'India' => '',
                                'Hong Kong' => '',
                                'Singapore' => '',
                                'Africa' => '',
                                'UAE' => '',
                                'UK' => '',
                                'Qatar' => '',
                                'Egypt' => '',
                                'KSA' => '',
                                'Canada' => '',
                                'USA' => ''];

                                foreach ($continents as $continent => $countries) { ?>
                                    <div class="flex flex-col gap-4 w-64 p-4 border-r-gray-150 <?php $keys = array_keys($continents); if ($continent !== $keys[1]) {
                                        echo 'hidden';
                                    } ?>" data-submenu2="<?php echo strtolower(str_replace(' ', '-', $continent)); ?>">
                                        <h2 class="gap-12 font-sans font-bold text-base text-purple-200">
                                            <?php echo $continent; ?>
                                        </h2>
                                        <div class="flex flex-col gap-4 font-sans font-normal text-sm text-purple-100">
                                            <?php foreach ($countries as $country) { ?>
                                                <a href="<?php echo $parsed_base_url; ?><?php echo $countryLinks[$country]; ?>">
                                                    <h3 class="cursor-pointer hover:underline hover:scale-105 transition-all duration-300">
                                                        <?php echo $country; ?>
                                                    </h3>
                                                </a>
                                            <?php } ?>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
                <script>
                function showSubmenu(event, submenu) {
                    // Hide all submenus
                    document.querySelectorAll('[data-submenu]').forEach(function(element) {
                        element.classList.add('hidden');
                    });

                    // Show the hovered submenu
                    document.querySelectorAll(`[data-submenu="${submenu}"]`).forEach(function(element) {
                        element.classList.remove('hidden');
                    });
                }

                function showSubmenu2(event, submenu) {
                    // Hide all submenus
                    document.querySelectorAll('[data-submenu2]').forEach(function(element) {
                        element.classList.add('hidden');
                    });

                    // Show the hovered submenu
                    document.querySelectorAll(`[data-submenu2="${submenu}"]`).forEach(function(element) {
                        element.classList.remove('hidden');
                    });
                }
                </script>
                <a href="<?php echo base_url(); ?>contact">
                    <button class="border border-white px-4 py-2 transition-all duration-300 hover:scale-110 lg:shadow-blue-dark-500/50 hover:bg-blue-dark hover:shadow-lg hover:rounded-lg">Contact us</button>
                </a>
            </div>
        </nav>
        <div class="z-40">
            <?php include_once ('header-mobile-menu.php'); ?>
        </div>
    </header>
</div>
<div id="regional" class="z-30 p-4 fixed inset-0 bg-black bg-opacity-50 overflow-auto hidden w-full h-full flex justify-center items-center" aria-role="modal">
        <div class="max-h-[80%] p-4 bg-white p-4 lg:p-8 rounded-lg  lg:max-w-[60%] overflow-auto" style="contain:content;color:black">
            
            <div class="relative flex flex-col">

                <div class="font-outfit font-normal text-xs px-4 py-2 lg:max-h-none item-center justify-center lg:flex-col  lg:bg-white ">
                <p>
                Would you like to visit our <?php echo ucwords($user_country); ?> site for a more personalized experience?
                </p>
                </div>

                <div class="flex flex-row justify-center gap-4">
                    <div style="cursor:pointer;" class="px-4" onclick="window.location.href='<?php echo base_url($user_countrycode);?>'">
                        Yes
                    </div>
                    <div aria-role="cancel" style="cursor:pointer;" class="px-4">
                        No
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

