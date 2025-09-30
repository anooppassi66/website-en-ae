<div id="menu" menu-trigger-for="menu-trigger" class="fixed top-0 right-0 transition-all duration-300 w-0 z-30 h-screen rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none enter:transition ease-out duration-100 overflow-y-auto" role="menu" aria-orientation="vertical" aria-labelledby="menu-trigger" tabindex="-1">
    <div class="bg-blue-dark flex justify-between p-4">
        <img src="<?php echo base_url(); ?>assets/logos/brand.svg" alt="Water and Shark logo" />
        <img src="<?php echo base_url(); ?>assets/icons/cancel-white.svg" onclick="hideModal(event)" alt="" />
    </div>
    <div class="w-full">
        <div class="item" id="about">
            <div data-header="about" onclick="toggleMenuAccordion('about', true)" class="px-6 py-3 font-outfit font-medium text-base text-blue-light flex justify-between cursor-pointer border-b border-white/10  <?php echo $title == 'about' ? 'active-menu' : '' ?>">
                <span>About</span>
                <img data-icon="about" src="<?php echo base_url(); ?>assets/icons/line-arrow-blue.svg" alt="" class="rotate-180" />
            </div>

            <div data-content="about" class="content h-full overflow-hidden transition-all duration-300">
                <ul class="flex flex-col gap-4 p-6 font-outfit font-normal text-sm text-black">
                    <li><a href="<?php echo base_url(); ?>about/who-we-are-our-journey">Who we are ?: Our Journey</a></li>
                    <li><a href="<?php echo base_url(); ?>about/purpose-vision-values">Mission, Purpose, Vision & Values</a></li>
                    <li><a href="<?php echo base_url(); ?>about/our-founder">Our Founder</a></li>
                    <li><a href="<?php echo base_url(); ?>about/our-people">Key People</a></li>
                    <li><a href="<?php echo base_url(); ?>about/become-our-member-firm">Become our Member Firm</a></li>
                    <!-- <li>
                                    <div class="flex flex-col gap-8 bg-gray-100 p-4">
                                        <h3 class="font-outfit font-medium text-sm">Check our Blogs</h3>
                                        <div class="flex flex-col gap-6">
                                            <img src="assets/images/about-menu-1.jpeg" class="w-full h-24" alt="" />
                                            <div class="flex gap-4 font-sans font-blue-150 font-bold text-sm">
                                                <span>Advanced analytics</span>
                                                <img src="assets/icons/right-arrow.svg" class="w-6" alt="" />
                                            </div>
                                            <span class="font-normal font-outfit text-xs font-purple-100">Lorem ipsum dolor sit</span>
                                        </div>
                                        <div class="flex flex-col gap-6">
                                            <img src="assets/images/about-menu-2.jpeg" class="w-full h-24" alt="" />
                                            <div class="flex gap-4 font-sans font-blue-150 font-bold text-sm">
                                                <span>Advanced analytics</span>
                                                <img src="assets/icons/right-arrow.svg" class="w-6" alt="" />
                                            </div>
                                            <span class="font-normal font-outfit text-xs font-purple-100">Lorem ipsum dolor sit</span>
                                        </div>
                                    </div>
                                </li> -->
                </ul>
            </div>
        </div>
        <!-- <div class="item" id="services">
                        <div data-header="services" onclick="toggleAccordion('services', true)" class="px-6 py-3 font-outfit font-medium text-base text-black flex justify-between cursor-pointer border-b border-white/10">
                            <span>Services</span>
                            <img data-icon="services" src="assets/icons/line-arrow-blue.svg" alt="" class="" />
                        </div>

                        <div data-content="services" class="content h-0 overflow-hidden transition-all duration-300 mx-6">
                            <div class="flex flex-col gap-6 text-black">
                                <h3 class="font-outfit font-medium text-sm pb-4 mt-4 border-b border-black/15">Features</h3>
                                <ul class="flex flex-col gap-4 font-outfit font-normal text-sm text-black">
                                    <li>Email Marketing</li>
                                    <li>Paid Advertising</li>
                                    <li>SEO & SEM</li>
                                    <li>Funnel Optimization</li>
                                    <li>Social Media</li>
                                </ul>
                            </div>
                            <div class="flex flex-col gap-6 text-black mb-4">
                                <h3 class="font-outfit font-medium text-sm pb-4 mt-4 border-b border-black/15">Use Cases</h3>
                                <ul class="flex flex-col gap-4 font-outfit font-normal text-sm text-black">
                                    <li>Email Marketing</li>
                                    <li>Paid Advertising</li>
                                    <li>SEO & SEM</li>
                                    <li>Funnel Optimization</li>
                                    <li>Social Media</li>
                                </ul>
                            </div>
                        </div>
                    </div>-->
        <div class="item" id="services">
            <a href="<?php echo base_url(); ?>services" onclick="toggleMenuAccordion('services_menu_items', true)">
                <div data-header="services" class="px-6 py-3 font-outfit font-medium text-base text-black flex justify-between cursor-pointer border-b border-white/10 <?php echo $title == 'services' ? 'active-menu' : '' ?>">
                    <span>Services</span>
                </div>
            </a>
            <div data-content="services_menu_items" class="content h-full overflow-hidden transition-all duration-300">
                <ul class="flex flex-col gap-4 p-6 font-outfit font-normal text-sm text-black">
                    <li>

                    </li>
                </ul>
            </div>
        </div>
        <div class="item" id="blogs">
            <a href="<?php echo base_url(); ?>blogs">
                <div data-header="blogs" class="px-6 py-3 font-outfit font-medium text-base text-black flex justify-between cursor-pointer border-b border-white/10 <?php echo $title == 'blog' ? 'active-menu' : '' ?>">
                    <span>Blogs</span>
                </div>
            </a>
        </div>
        <div class="item" id="careers">
            <a href="<?php echo base_url(); ?>careers">
                <div data-header="careers" class="px-6 py-3 font-outfit font-medium text-base text-black flex justify-between cursor-pointer border-b border-white/10 <?php echo $title == 'careers' ? 'active-menu' : '' ?>">
                    <span>Careers</span>
                </div>
            </a>
        </div>
        <div class="item" id="industries">
            <a href="<?php echo base_url(); ?>industries">
                <div data-header="industries" class="px-6 py-3 font-outfit font-medium text-base text-black flex justify-between cursor-pointer border-b border-white/10 <?php echo $title == 'industries' ? 'active-menu' : '' ?>">
                    <span>Industries</span>
                </div>
            </a>
        </div>
        <div class="item" id="insights">
            <a href="<?php echo base_url(); ?>insights">
                <div data-header="insights" class="px-6 py-3 font-outfit font-medium text-base text-black flex justify-between cursor-pointer border-b border-white/10 <?php echo $title == 'insights' ? 'active-menu' : '' ?>">
                    <span>Insights</span>
                </div>
            </a>
        </div>
        <div class="item" id="news">
            <a href="<?php echo base_url(); ?>news">
                <div data-header="news" class="px-6 py-3 font-outfit font-medium text-base text-black flex justify-between cursor-pointer border-b border-white/10 <?php echo $title == 'news' ? 'active-menu' : '' ?>">
                    <span>News</span>
                </div>
            </a>
        </div>
        <div class="item" id="locations-mobile">
            <div data-header="locations" onclick="toggleMenuAccordion('locations', true)" class="px-6 py-3 font-outfit font-medium text-base text-blue-light flex justify-between cursor-pointer border-b border-white/10">
                <span>Locations</span>
                <img data-icon="locations" src="<?php echo base_url(); ?>assets/icons/line-arrow-blue.svg" alt="" class="rotate-180" />
            </div>

            <div data-content="locations" class="content h-full overflow-hidden transition-all duration-300">
                <ul class="flex flex-col gap-4 p-6 font-outfit font-normal text-sm text-black">
                    <li>
                    <?php
                    $parsedUrl = parse_url(base_url());
                    $parsed_base_url = $parsedUrl['scheme'] . "://" . $parsedUrl['host']."/";?>
                    <h3 class="cursor-pointer font-medium hover:underline hover:scale-105 transition-all duration-300" onclick="sessionStorage.setItem('global', 'true'); window.location.href='<?php echo $parsed_base_url; ?>'">
                                Global
                            </h3>
                    </li>
                    <?php

                    $continents = [
                        'Asia Pacific' => ['Australia', 'India', 'Hong Kong', 'Singapore'],
                        'Europe, Middle East & Africa' => ['Africa', 'UAE', 'UK', 'Qatar', 'Egypt', 'KSA'],
                        'America' => ['Canada', 'USA']
                    ];
                    $continentLinks = [
                        'Asia Pacific' => 'javascript:void(0)',
                        'Europe, Middle East & Africa' => 'javascript:void(0)',
                        'America' => 'javascript:void(0)'
                    ];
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

                    foreach ($continents as $continent => $countries) { ?>
                        <li class="last:pb-8">
                            <h3 class="cursor-pointer font-medium hover:underline hover:scale-105 transition-all duration-300" onclick="toggleSubMenu('<?php echo strtolower(str_replace(' ', '-', $continent)); ?>')">
                                <?php echo $continent; ?>
                            </h3>
                            <ul id="submenu-<?php echo strtolower(str_replace(' ', '-', $continent)); ?>" class="hidden pl-4 pb-8">
                                <?php foreach ($countries as $country) { ?>
                                    <li>
                                        <a href="<?php echo $parsed_base_url ?><?php echo $countryLinks[$country]; ?>" class="block py-2">
                                            <?php echo $country; ?>
                                        </a>
                                    </li>
                                <?php } ?>
                            </ul>
                        </li>
                    <?php } ?>
                </ul>
            </div>
        </div>
        <!-- <a href="<?php echo base_url(); ?>about" class="text-gray-700 py-4 block text-sm border-b border-gray-300/20 p-4  <?php echo $title == 'about' ? 'active-menu' : '' ?>" role="menuitem" tabindex="-1">About</a>
                    <a href="<?php echo base_url(); ?>services" class="text-gray-700 py-4 block text-sm border-b border-gray-300/20 p-4  <?php echo $title == 'services' ? 'active-menu' : '' ?>" role="menuitem" tabindex="-1">Services</a>
                    <a href="<?php echo base_url(); ?>blogs" class="text-gray-700 py-4 block text-sm border-b border-gray-300/20 p-4  <?php echo $title == 'blog' ? 'active-menu' : '' ?>" role="menuitem" tabindex="-1">Blogs</a>
                    <a href="<?php echo base_url(); ?>careers" class="text-gray-700 py-4 block text-sm border-b border-gray-300/20 p-4  <?php echo $title == 'careers' ? 'active-menu' : '' ?>" role="menuitem" tabindex="-1">Careers</a>
                    <a href="<?php echo base_url(); ?>industries" class="text-gray-700 py-4 block text-sm border-b border-gray-300/20 p-4  <?php echo $title == 'industries' ? 'active-menu' : '' ?>" role="menuitem" tabindex="-1">Industries</a>
                    <a href="<?php echo base_url(); ?>insights" class="text-gray-700 py-4 block text-sm border-b border-gray-300/20 p-4  <?php echo $title == 'insights' ? 'active-menu' : '' ?>" role="menuitem" tabindex="-1">Insights</a>
                    <a href="<?php echo base_url(); ?>news" class="text-gray-700 py-4 block text-sm border-b border-gray-300/20 p-4  <?php echo $title == 'news' ? 'active-menu' : '' ?>" role="menuitem" tabindex="-1">News</a> -->
    </div>
</div>

<script>
    function toggleSubMenu(id) {
        const submenu = document.getElementById('submenu-' + id);
        submenu.classList.toggle('hidden');
    }

    function toggleMenuAccordionmobile(id, single) {
        const content = document.querySelector('[data-content="' + id + '"]');
        const icon = document.querySelector('[data-icon="' + id + '"]');
        if (content.classList.contains('h-full')) {
            content.classList.remove('h-full');
            icon.classList.remove('rotate-0');
            icon.classList.add('rotate-180');
        } else {
            if (single) {
                document.querySelectorAll('.content').forEach(el => {
                    el.classList.remove('h-full');
                });
                document.querySelectorAll('[data-icon]').forEach(el => {
                    el.classList.remove('rotate-0');
                    el.classList.add('rotate-180');
                });
            }
            content.classList.add('h-full');
            icon.classList.add('rotate-0');
            icon.classList.remove('rotate-180');
        }
    }
</script>