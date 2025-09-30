<!DOCTYPE html>
<html lang="en">


<head>
    <title>
        <?php echo $blogview->title; ?>
    </title>
    <meta charset="utf-8">
    <meta name="title" content="<?php echo $blogview->meta_title; ?>">
    <meta name="description" content="<?php echo $blogview->meta_description; ?>">
    <meta name="robots" content="" />
    <meta name="keywords" content="<?php echo $blogview->meta_keywords; ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="" />
    <link rel="canonical" href="<?php echo base_url(); ?>blog/<?php echo $blogview->link; ?>" />
    <?php include_once ('headlink.php') ?>
    <style type="text/css">
        .cls-blog-details {
            font-size:16px;
        p {
          margin:5px 0;
          font-size: 16px;
          font-weight: 400;
        }
        h2 {
            margin:10px 0;
          font-size: 28px;
          font-weight: 600;
          color: #2151ff;
        }
        h3 {
            margin-top:15px;
          font-size: 20px;
          /* color: #2151ff; */
        }

        h4 {
            margin-top:15px;
            font-size: 18px;
            /* color: #2151ff; */
        }

        h5 {
            margin-top:15px;
            font-size: 16px;
            /* color: #2151ff; */
        }

        ul {
            margin:10px 0;
            list-style: decimal;
            li {
                margin:5px 0;
                margin-left: 2rem;
            }
        }
        ol {
            margin:10px 0;
          list-style: disc;
          li {
            margin:5px 0;
            margin-left: 2rem;
          }
        }
        dt {
            margin-top:15px;
        }

        dd {
            margin-bottom:15px;
        }
        a{
            color:blue !important;
            text-decoration:underline !important;
            
        }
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
        <a href="<?php echo base_url(); ?>blogs">
            <button class="flex gap-2 items-center font-outfit font-normal text-xs text-gray-500">Blogs</button>
        </a>
        <img src="<?php echo base_url(); ?>assets/icons/back-arrow-gray.svg" alt="blog" />
        <a href="<?php echo base_url(); ?>blog/<?php echo $blogview->link; ?>">
            <button class="flex gap-2 items-center font-outfit font-normal text-xs text-gray-500">
                <?php echo $blogview->title; ?>
            </button>
        </a>

    </div>
    <!-- Blog Title -->
    <h1 class="font-crimson font-semibold text-2xl m-4 lg:text-3xl lg:mx-48 mt-10" >
        <?php echo $blogview->title; ?>
    </h1>

    <!-- Social -->
    <div class="flex gap-8 items-center mt-8 mx-4 lg:mx-48">
        <img class="hover:scale-125 transition-all duration-300 cursor-pointer" src="<?php echo base_url(); ?>assets/logos/twitter-blue.svg"
            alt="Twitter" />
        <img class="hover:scale-125 transition-all duration-300 cursor-pointer" src="<?php echo base_url(); ?>assets/logos/linkedin-blue.svg"
            alt="LinkedIn" />
        <img class="hover:scale-125 transition-all duration-300 cursor-pointer" src="<?php echo base_url(); ?>assets/logos/facebook-blue.svg"
            alt="Facebook" />
        <img class="hover:scale-125 transition-all duration-300 cursor-pointer" src="<?php echo base_url(); ?>assets/logos/link-blue.svg"
            alt="Copy Link" />
    </div>

    <div class="my-10 mx-4 border-b border-black/20 lg:mx-48"></div>

    <!-- Blog content -->

    <div class="flex flex-col gap-4 px-4 font-outfit font-normal text-base lg:mx-48">
      <!-- <img src="<?php echo base_url() . 'assets/img/blog/' . $blogview->blogid . '/' . $blogview->coverimg; ?>"
      alt="<?php echo $blogview->coverimg ?>" alt="" /> -->

      <?php
$blogid = $blogview->blogid;
$image  = $blogview->coverimg;

// Build the localized base URL (with country prefix)
$localeBaseUrl = base_url(); // e.g., https://www.waterandshark.com/en-in/

// Build primary image URL
$primaryUrl = $localeBaseUrl . 'assets/img/blog/' . $blogid . '/' . $image;

// Build fallback URL by stripping country code from base_url
$fallbackUrl = preg_replace('#https://www\.waterandshark\.com/[a-z]{2}-[a-z]{2}/#i', 'https://www.waterandshark.com/', $primaryUrl);
?>

<!-- Render the image with data-fallback for JS to use -->
<img class="js-fallback-img" src="<?php echo $primaryUrl; ?>"
     data-fallback="<?php echo $fallbackUrl; ?>"
     />





            <span> <?php echo date("F", strtotime($blogview->created)) . ' ' . date("d", strtotime($blogview->created)) . ', ' . date("Y", strtotime($blogview->created)); ?> </span>

            <div class="cls-blog-details">
                <?php echo $blogview->content; ?>
            </div>
        </div>

        <!-- Desktop Contact us -->
        <div class=" hidden lg:flex mx-16 bg-blue-dark mt-16 text-white">
        <div class="basis-1/3 flex flex-col justify-center pl-16">
            <div class="font-crimson font-semibold text-2xl">Contact us today for personalised accounting and legal
                solutions</div>
            <div class="font-outfit font-normal text-sm mt-4">Serving clients across 4 continents</div>
        </div>
        <img src="<?php echo base_url(); ?>assets/images/white-side-design.svg" class="h-80 mt-[-2rem] ml-[-10rem] basis-1/3" />
        <div class="basis-1/3 flex justify-center items-center">
            <button
                class="font-outfit font-normal text-base bg-black text-white flex gap-6 items-center py-4 px-12 transition-all duration-300 hover:scale-110 hover:shadow-xl hover:rounded-lg">Schedule
                a Consultation <img src="<?php echo base_url(); ?>assets/icons/right-arrow-white.svg" class="w-6" /></button>
        </div>
    </div>

    <!-- Recommended blogs -->
    <?php if ($related_blogs) { ?>
        <div class="mt-12 mb-8 px-4 lg:px-16">
            <div class="mb-8 font-crimson font-semibold text-2xl">Recommended Blogs</div>

            <div class="flex flex-col gap-4 lg:flex-row lg:flex-wrap lg:gap-0">
                <?php foreach ($related_blogs as $blog) { ?>
                    <?php $day = date("d", strtotime($blog->created));
                    $month = date("F", strtotime($blog->created));
                    $year = date("Y", strtotime($blog->created)); ?>
                    <div class="lg:pr-4 lg:pb-4 lg:basis-1/3">
                        <div class="flex border border-black/15 p-4 flex flex-col gap-6">
                                <img src="<?php echo '/assets/img/blog/' . $blog->blogid . '/' . $blog->thumbimg ?>"
                                alt="" />
                            <h1 class="font-outfit font-bold text-sm">
                                <?php echo $blog->title; ?>
                            </h1>
                            <span class="font-outfit font-light text-sm">
                                <?php echo $blog->short; ?>
                            </span>
                            <div class="border-t border-black/15"></div>
                            <div class="flex justify-between items-center">
                                <div class="font-outfit font-bold text-sm">
                                    <?php echo $day . ' ' . $month . ', ' . $year ?>
                                </div>
                                <a href="<?php echo base_url('blog/' . $blog->link) ?>">
                                    <button
                                        class="border text-blue-light border-blue-light py-4 px-6 font-outfit font-semibold text-sm transition-all duration-300 hover:bg-blue-light hover:text-white hover:rounded-lg hover:shadow-xl group">Read
                                        full blog <img src="<?php echo base_url(); ?>assets/icons/right-arrow.svg"
                                            class="w-2 ml-2 inline group-hover:[filter:brightness(0)_saturate(100%)_invert(100%)_sepia(0%)_saturate(7500%)_hue-rotate(168deg)_brightness(103%)_contrast(103%)]"
                                            alt="" /></button>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php } ?>

            </div>
        </div>


        <!-- View More -->
        <div class="hidden lg:flex items-center justify-center my-10">
            <a href="<?php echo base_url(); ?>blogs"><button
                    class="border border-black px-10 py-4 transition-all duration-300 hover:scale-110 hover:shadow-xl hover: rounded-lg">
                    View More</button></a>
        </div>
    <?php } ?>

    <!-- Subscribe -->
    <div class="hidden lg:flex lg:w-full lg:px-16 my-12">
        <!-- <div class="flex mt-8 bg-black text-white px-4 items-center lg:basis-1/2 lg:mt-0">
            <div class="basis-2/3 flex flex-col gap-4 py-8 lg:pl-16">
                <h1 class="font-crimson font-semibold text-xl lg:text-2xl">Subscribe and stay updated on new blogs
                </h1>
                <h3 class="font-outfit font-normal text-sm">Stay updated about Water & Shark news as it happens</h3>
            </div>
            <img src="<?php echo base_url(); ?>assets/images/white-side-design.svg" class="basis-1/3 ml-[-8rem] mt-[-2rem] lg:hidden"
                alt="" />
            <img src="<?php echo base_url(); ?>assets/images/white-blue-side-design.svg" class="hidden lg:block basis-1/3 mt-[-2rem] lg:h-96"
                alt="" />
        </div>

        <div
            class="lg:flex gap-8 items-center bg-blue-light py-8 px-4 lg:basis-1/2 lg:flex-col lg:pr-16 lg:items-start lg:justify-center">
            <div class="w-full flex justify-start items-center relative">
                <input placeholder="Enter your email address" type="email" name="email" id="subEmail"
                    class="form-input w-full p-4 text-gray-300 font-outift font-normal text-sm lg:mt-0 focus:outline-none" />
            </div>
            <button
                class="w-full p-4 mt-4 font-semibold text-sm text-white border border-white font-outfit lg:mt-0 lg:px-20 lg:w-auto transition-all duration-300 hover:bg-blue-dark hover:rounded-lg hover:shadow-xl hover:scale-110">Subscribe</button>
        </div> -->
    </div>


    <!--================BLOGS=================-->

    <!--================FOOTER =================-->
    <?php include_once ('footer.php') ?>

    <!--================FOOTER END =================-->

    <script type='text/javascript' language='javascript'>
        $(document).ready(function (event) {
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

                success: function (data) {

                    $('#getblog').html(data);
                    $("#getblog .cut").each(function (i) {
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
        $('.filterblog').on('change', function () {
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

                success: function (data) {
                    if (data != '') {
                        $('#getblog').html('');
                        $('#getblog').html(data);
                        $("#getblog .cut").each(function (i) {
                            len = $(this).text().length;
                            if (len > 108) {
                                $(this).text($(this).text().substr(0, 108) + '…');
                            }
                        });
                    }

                    else {
                        $('#getblog').html('<div class="col-md-12"><img src="<?php echo base_url(); ?>assets/img/icons/noresult.gif" style="width:60%;margin:0px auto;display:block;"></div>');
                    }
                }
            });

        });

    </script>


    <!-- Swiper JS -->
    <?php include_once ('bottomlink.php') ?>
</body>

</html>