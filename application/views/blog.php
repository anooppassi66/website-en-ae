<!DOCTYPE html>
<html lang="en">

<head>
    <title>Water & Shark Blog Updates</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Read the latest blogs on various topics at Water and Shark's Blog.">
    <meta name="robots" content="" />
    <meta name="keywords" content="" />
    <link rel="canonical" href="<?php echo base_url(); ?>blog" />
    <?php include_once('headlink.php') ?>

    <style>
        .section-1,
        .section-1080,
        .section-2 {
            display: none;
        }

        @media (min-width: 1440px) {
            .section-1 {
                display: block;
            }
        }

        @media (min-width: 1024px) and (max-width: 1439px) {
            .section-1080 {
                display: block;
            }
        }

        @media (max-width: 1023px) {
            .section-2 {
                display: block;
            }
        }

        .pagination-container {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 30px;
            margin-bottom: 30px;
        }

        .pagination-btn {
            background-color: #ffffff;
            color: #6b7280;
            padding: 8px 16px;
            margin: 0;
            border: 1px solid #d1d5db;
            border-radius: 0;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            font-size: 14px;
        }

        .pagination-btn:hover {
            background-color: #f3f4f6;
            border-color: #d1d5db;
            color: #1a56db;
            transform: translateY(-1px);
        }

        .pagination-btn.active {
            background-color: #e1effe;
            color: #6b7280;
            cursor: default;
            border-color: #3b82f6;
        }

        .pagination-btn.disabled {
            background-color: #e5e7eb;
            color: #9ca3af;
            cursor: not-allowed;
        }

        .pagination-btn:focus {
            outline: none;
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.5);
        }
    </style>
</head>
<?php include_once('tawk.php') ?>

<body>
    <div class="lg:sticky top-0 bg-black text-white z-[60]">
        <?php include_once('header-black.php') ?>
    </div>
    <div class="bg-black">
        <!-- Breadcrumb -->
        <div class="bg-black flex p-4 gap-2  lg:mx-48">
            <a href="<?php echo base_url(); ?>">
                <button class="flex gap-2 items-center font-outfit font-normal text-xs text-gray-500">Home</button>
            </a>
            <img src="<?php echo base_url(); ?>assets/icons/back-arrow-gray.svg" alt="Back" />
            <a href="<?php echo base_url(); ?>blogs">
                <button class="flex gap-2 items-center font-outfit font-normal text-xs text-white">Blogs</button>
            </a>

        </div>
    </div>
    <div class="flex flex-col bg-black text-white">
        <!--================BLOGS=================-->
        <div class="flex flex-col h-full lg:flex-row lg:pl-16 lg:pr-0 lg:h-[50vh] lg:justify-between">
            <div class="basis-1/3 pt-8 lg:pt-0 lg:basis-1/2 lg:flex lg:flex-col lg:gap-8 lg:justify-center px-4">
                <h1 class="font-crimson text-2xl font-semibold lg:font-crimson lg:text-5xl">Blogs</h1>
                <h3 class="mt-4 font-outift text-sm font-normal lg:mt-0">A collection of stories about our people, our
                    capabilities, our research, and the ever-changing face of our firm.</h3>
                <div class="flex gap-10 items-center mt-8">
                    <img class="hover:scale-125 transition-all duration-300 cursor-pointer" src="<?php echo base_url(); ?>assets/logos/twitter-dark.svg" alt="Twitter" />
                    <img class="hover:scale-125 transition-all duration-300 cursor-pointer" src="<?php echo base_url(); ?>assets/logos/linkedin-dark.svg" alt="LinkedIn" />
                    <img class="hover:scale-125 transition-all duration-300 cursor-pointer" src="<?php echo base_url(); ?>assets/logos/facebook-dark.svg" alt="Facebook" />
                    <img class="hover:scale-125 transition-all duration-300 cursor-pointer" src="<?php echo base_url(); ?>assets/logos/link-dark.svg" alt="Copy Link" />
                </div>
            </div>
            <div>
                <img src="<?php echo base_url(); ?>assets/images/blog-banner.svg" class="mt-12 lg:hidden" alt="Blogs banner" />
                <img src="<?php echo base_url(); ?>assets/images/blog-banner-desktop.svg" class="hidden h-full mt-0 lg:block" alt="Blogs banner" />
            </div>
        </div>
    </div>

    <!-- Desktop Filters -->

    <div class="hidden my-8 mx-16 lg:block">
        <form class="flex justify-end gap-8" method="post">
            <select id="geography" name="geography" class="filterblog p-2 text-gray-300 pr-8 border border-black/20 font-outfit text-sm font-light">
                <option selected value="">Choose a country</option>
                <option value="India">India</option>
                <option value="USA">United States of America</option>
                <option value="UAE">United Arab Emirates</option>
                <option value="UK">United Kingdom</option>
                <option value="Singapore">Singapore</option>
                <option value="Australia">Australia</option>
                <option value="Canada">Canada</option>
                <option value="Africa">Africa</option>
            </select>
            <select id="month" name="month" class="filterblog p-2 text-gray-300 pr-8 border border-black/20 font-outfit text-sm font-light">
                <option selected value="">Choose a month</option>
                <option value="01">Jan</option>
                <option value="02">Feb</option>
                <option value="03">Mar</option>
                <option value="04">Apr</option>
                <option value="05">May</option>
                <option value="06">Jun</option>
                <option value="07">July</option>
                <option value="08">Aug</option>
                <option value="09">Sept</option>
                <option value="10">Oct</option>
                <option value="11">Nov</option>
                <option value="12">Dec</option>
            </select>
            <select id="year" name="year" class="filterblog p-2 text-gray-300 pr-8 border border-black/20 font-outfit text-sm font-light">
                <option selected value="">Choose a year</option>
                <option value="2024">2025</option>
                <option value="2024">2024</option>
                <option value="2023">2023</option>
                <option value="2022">2022</option>
                <option value="2021">2021</option>
                <option value="2020">2020</option>
                <option value="2019">2019</option>
                <option value="2018">2018</option>
                <option value="2017">2017</option>
            </select>
        </form>
    </div>


    <!-- Subscribe -->
    <!-- 1 -->
    <div class="section-1">
        <div class="hidden lg:flex lg:w-full lg:px-16 relative section-1">
            <img src="https://imgur.com/RMvmjZX.jpg" alt="Background Image" style="width: 100%; height: auto;">
            <div class="flex mt-8 bg-transparent text-white px-4 items-center lg:basis-1/2 lg:mt-0 absolute lg:left-0">
                <div class="basis-2/3 flex flex-col gap-2 py-14 lg:pl-16">
                    <h2 class="font-crimson font-semibold text-xl md:text-lg lg:text-2xl">Subscribe and stay updated on
                        new blogs</h2>
                    <h3 class="font-outfit font-normal text-sm md:text-xs">Stay updated about Water & Shark news as it
                        happens</h3>
                </div>
            </div>

            <div class="lg:flex gap-4 items-center bg-transparent py-20 px-8 lg:basis-1/2 lg:flex-col lg:pr-0 lg:items-start lg:justify-center lg:absolute lg:bottom-[-1] lg:right-40">
                <form id="subscription-form-1" class="w-full flex flex-col gap-4 items-start">
                    <div class="w-full flex justify-start items-center relative">
                        <input placeholder="Enter your email address" type="email" name="email" id="email-1-1" class="form-input p-4 text-gray-300 font-outfit font-normal text-lg lg:mt-0" style="width: 600px;" required />
                    </div>
                    <button type="submit" class="w-full py-4 px-16 mt-4 font-semibold text-sm text-white border border-white font-outfit lg:mt-0 lg:px-20 lg:w-auto transition-all duration-300 hover:bg-blue-dark hover:rounded-lg hover:shadow-xl hover:scale-110">Subscribe</button>
                </form>
            </div>
        </div>
    </div>

    <!-- 1080 -->
    <div class="section-1080">
        <div class="hidden lg:flex lg:w-full lg:px-16 relative section-1080">
            <img src="https://imgur.com/RMvmjZX.jpg" alt="Background Image" style="width: 100%; height: auto;">
            <div class="flex mt-6 bg-transparent text-white px-4 items-center lg:basis-1/2 lg:mt-0 absolute lg:left-10">
                <div class="basis-3/4 flex flex-col gap-3 py-10 lg:pl-16">
                    <h2 class="font-crimson font-regular text-xl md:text-xl">Subscribe and stay updated on new blogs
                    </h2>
                    <h3 class="font-outfit font-normal" style="font-size: 0.65rem;">Stay updated about Water & Shark
                        news as it happens</h3>
                </div>
            </div>

            <div class="lg:flex gap-4 items-center bg-transparent py-8 px-8 lg:basis-1/2 lg:flex-col lg:pr-0 lg:items-start lg:justify-center lg:absolute lg:bottom-[-1] lg:right-20">
                <form id="subscription-form-2" class="w-full flex flex-col gap-4 items-start">
                    <div class="w-full flex justify-start items-center relative">
                        <input placeholder="Enter your email address" type="email" name="email" id="email-2-1" class="form-input p-4 text-gray-300 font-outfit font-normal text-lg lg:mt-0" style="width: 400px;" required />
                    </div>
                    <button type="submit" class="w-full py-4 px-16 mt-4 font-semibold text-sm text-white border border-white font-outfit lg:mt-0 lg:px-20 lg:w-auto transition-all duration-300 hover:bg-blue-dark hover:rounded-lg hover:shadow-xl hover:scale-110">Subscribe</button>
                </form>
            </div>
        </div>
    </div>

    <!-- 2 -->
    <div class="section-2">
        <div class="lg:flex lg:hidden lg:w-full lg:px-16 section-2">
            <div class="flex mt-8 bg-black text-white px-4 items-center lg:basis-1/2 lg:mt-0">
                <div class="basis-2/3 flex flex-col gap-4 py-8 lg:pl-16">
                    <h2 class="font-crimson font-semibold text-xl lg:text-2xl">Subscribe and stay updated on new blogs
                    </h2>
                    <h3 class="font-outfit font-normal text-sm">Stay updated about Water & Shark news as it happens</h3>
                </div>
                <img src="<?php echo base_url(); ?>assets/images/white-side-design.svg" class="basis-1/3 ml-[-8rem] mt-[-2rem] lg:hidden" alt="" />
                <img src="<?php echo base_url(); ?>assets/images/white-blue-side-design.svg" class="hidden lg:block basis-1/3 mt-[-2rem] lg:h-96 " alt="" />
            </div>

            <div class="lg:flex gap-8 items-center bg-blue-light py-8 px-4 lg:basis-1/2 lg:flex-col lg:pr-16 lg:items-start lg:justify-center">
                <form id="subscription-form-3" class="w-full flex flex-col gap-4 items-start">
                    <div class="w-full flex justify-start items-center relative">
                        <input placeholder="Enter your email address" type="email" name="email" id="email-3" class="form-input w-full p-4 text-gray-300 font-outfit font-normal text-sm lg:mt-0" required />
                    </div>
                    <button type="submit" class="w-full p-4 mt-4 font-semibold text-sm text-white border border-white font-outfit lg:mt-0 lg:px-20 lg:w-auto transition-all duration-300 hover:bg-blue-dark hover:rounded-lg hover:shadow-xl hover:scale-110">Subscribe</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('form[id^="subscription-form-"]').forEach(function(form) {
                form.addEventListener('submit', function(event) {
                    event.preventDefault();
                    const formData = new FormData(form);
                    fetch('<?php echo base_url() . "subscriber/subscribe" ?>', {
                            method: 'POST',
                            body: formData
                        })
                        .then(response => response.json())
                        .then(data => {
                            alert(data.message);
                            if (data.status === 'success') {
                                form.reset();
                            }
                        })
                        .catch(error => console.error('Error:', error));
                });
            });
        });
    </script>


    <div id="getblog" class="m-4 flex flex-col gap-4 lg:flex-row lg:flex-wrap lg:mb-0 lg:m-16 lg:gap-0 ">

    </div>
    <div id="pagination" class="pagination-container"></div>



    <!--================BLOGS=================-->

    <!--================FOOTER =================-->
    <?php include_once('footer.php') ?>

    <script>

</script>

    <!--================FOOTER END =================-->
    <script type='text/javascript' language='javascript'>
        function loadBlogs(page = 1) {
            var country = $('#geography').val();
            var month = $('#month').val();
            var year = $('#year').val();
            $.ajax({
                url: "<?php echo base_url(); ?>admin/filterblog",
                type: 'POST',
                data: {
                    'geography': country,
                    'month': month,
                    'year': year,
                    'page': page
                },
                dataType: 'JSON',
                success: function(data) {
                    $('#getblog').html(data.output);
                    $('#pagination').html(data.pagination);
                    
                    $('#getblog img').each(function () {
    var $img = $(this);
    var originalSrc = $img.attr('src');

    if (originalSrc) {
        // Strip locale part (e.g., /en-in/)
        var fallbackSrc = originalSrc
            .replace(/https:\/\/www\.waterandshark\.com\/[a-z]{2}-[a-z]{2}/i, 'https://www.waterandshark.com')
            .replace(/\/[a-z]{2}-[a-z]{2}\//i, '/');

        // Create test image to validate the original
        var testImg = new Image();
        testImg.onload = function () {
            // Valid image, do nothing
        };
        testImg.onerror = function () {
            // Invalid original image, use fallback
            $img.attr('src', fallbackSrc);
        };
        testImg.src = originalSrc;
    }
});

                    // Truncate text if necessary
                    $("#getblog .cut").each(function(i) {
                        len = $(this).text().length;
                        if (len > 108) {
                            $(this).text($(this).text().substr(0, 108) + '…');
                        }
                    });
                    

                    // Bind click event to pagination buttons
                    $('.pagination-btn').on('click', function() {
                        var selectedPage = $(this).data('page');
                        if (!$(this).hasClass('active')) {
                            loadBlogs(selectedPage);
                        }
                    });

                    showPaginationButtons(page);
                }
            });

            
        }

        function showPaginationButtons(page) {
            var totalPages = $('.pagination-btn').length - 4;
            $('.pagination-btn').hide();

            // Always show First and Last buttons
            $('.pagination-btn[data-page="1"]').show();
            $('.pagination-btn[data-page="' + totalPages + '"]').show();

            // Show Previous button if current page is not the first
            if (page > 1) {
                $('.pagination-btn[data-page="' + (page - 1) + '"]').show();
            }

            // Show Next button if current page is not the last
            if (page < totalPages) {
                $('.pagination-btn[data-page="' + (page + 1) + '"]').show();
            }

            // If current page is near the beginning (first 3 pages)
            if (page <= 3) {
                for (var i = 1; i <= 5 && i <= totalPages; i++) {
                    $('.pagination-btn[data-page="' + i + '"]').show();
                }
            }
            // If current page is near the end (last 3 pages)
            else if (page >= totalPages - 2) {
                for (var i = totalPages - 4; i <= totalPages; i++) {
                    $('.pagination-btn[data-page="' + i + '"]').show();
                }
            }
            // Otherwise show 2 pages before and after the current page
            else {
                for (var i = page - 2; i <= page + 2; i++) {
                    $('.pagination-btn[data-page="' + i + '"]').show();
                }
            }

            // Set the current page as active
            $('.pagination-btn').removeClass('active');
            $('.pagination-btn[data-page="' + page + '"]').addClass('active');
        }

        $(document).ready(function() {
            setTimeout(() => {
                // Initial load
                loadBlogs();
            }, 300);

            // Bind change event to filters
            $('.filterblog').on('change', function() {
                setTimeout(() => {
                    loadBlogs();
                }, 300);
            });
        });
    </script>

    <script type='text/javascript' language='javascript'>
        $(document).ready(function(event) {
            var country = $('#geography').val();
            var month = $('#month').val();
            var year = $('#year').val();
            $.ajax({
                url: "<?php echo base_url(); ?>admin/filterblog",
                type: 'POST',
                data: {
                    'geography': country,
                    'month': month,
                    'year': year,
                },
                dataType: 'JSON',

                success: function(data) {

                    $('#getblog').html(data);
                    $("#getblog .cut").each(function(i) {
                        len = $(this).text().length;
                        if (len > 108) {
                            $(this).text($(this).text().substr(0, 108) + '…');
                        }
                    });
                }
            });


        });
    </script>

    <script>
        $('.filterblog').on('change', function() {
            var country = $('#geography').val();
            var month = $('#month').val();
            var year = $('#year').val();
            $.ajax({
                url: "<?php echo base_url(); ?>admin/filterblog",
                type: 'POST',
                data: {
                    'geography': country,
                    'month': month,
                    'year': year,
                },
                dataType: 'JSON',

                success: function(data) {
                    if (data != '') {
                        $('#getblog').html('');
                        $('#getblog').html(data);
                        $("#getblog .cut").each(function(i) {
                            len = $(this).text().length;
                            if (len > 108) {
                                $(this).text($(this).text().substr(0, 108) + '…');
                            }
                        });
                    } else {
                        $('#getblog').html('<div class="col-md-12"><img src="<?php echo base_url(); ?>assets/img/icons/noresult.gif" style="width:60%;margin:0px auto;display:block;"></div>');
                    }
                }
            });

        });
    </script>
    <!-- Swiper JS -->
    <?php include_once('bottomlink.php') ?>
</body>

</html>