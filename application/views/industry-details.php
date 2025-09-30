<!DOCTYPE html>
<html lang="en">

<head>
    <title><?php echo $industry->title; ?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="title" content="<?php echo $industry->meta_title; ?>">
    <meta name="description"
        content="<?php echo $industry->meta_description; ?>">
    <meta name="robots" content="" />
    <meta name="keywords" content="<?php echo $industry->meta_keywords; ?>" />
    <link rel="canonical" href="<?php echo base_url(); ?>industries/<?php echo $industry->industry; ?>" />

    <?php include_once ('headlink.php') ?>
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
      <a href="<?php echo base_url(); ?>industries">
        <button class="flex gap-2 items-center font-outfit font-normal text-xs text-gray-500">Industries</button>
      </a>
      <img src="<?php echo base_url(); ?>assets/icons/back-arrow-gray.svg" alt="Back" />
      <a href="<?php echo base_url(); ?>industries/<?php echo $industry->industry; ?>">
        <button class="flex gap-2 items-center font-outfit font-normal text-xs text-black"><?php echo $industry->industry_display_name; ?></button>
      </a>
      
    </div>

    <!-- Banner -->

    <div class="bg-gradient-to-b from-blue-light to-blue-dark text-white px-4 flex flex-col gap-12 mb-16 lg:flex-row lg:justify-between lg:pl-16 lg:pr-0">
        <div class="lg:flex lg:flex-col lg:justify-center lg:gap-12">
            <h1 class="font-crimson font-semibold text-2xl pt-20 lg:text-3xl capitalize">
            <?php echo $industry->industry_display_name; ?>
            </h1>
            <div class="font-outfit font-normal text-base lg:pb-16">
            <?php echo $industry->industry_tagline; ?>
            </div>
        </div>
        <img src="<?php echo base_url(); ?>assets/<?php echo str_replace(' ', '%20', $industry->image); ?>" class="mb-[-4rem] lg:h-[60vh] lg:mt-20" alt="" />
    </div>



    <div class="font-outfit font-normal text-xs mx-4 pt-8 lg:font-light lg:text-base lg:mx-16 lg:pt-16"><?php echo $industry->industry_intro; ?></div>

    <!-- Help -->
    <div class="font-crimson font-semibold text-2xl mt-12 mx-4 lg:mt-24 lg:mx-16">How Can we Help?</div>
    <div class="m-4 border-t-2 border-blue-light lg:mx-16 lg:my-8"></div>

    <div class="flex flex-col m-4 gap-8 lg:mx-16 lg:gap-12">
      <span class="font-outfit font-light text-xs lg:text-base"><?php echo $industry->industry_help; ?></span>
      <ul class="font-outfit font-normal text-xs list-disc flex flex-col gap-4 mx-8 lg:text-base">

        <?php foreach(explode("|",$industry->industry_services)  as $listitem) {;  ?>
        <li> <?php echo $listitem; ?></li>
            <?php  } ?>
      </ul>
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
    <!--================FOOTER =================-->
    <?php include_once ('footer.php') ?>

    <!--================FOOTER END =================-->
    <?php include_once ('bottomlink.php') ?>
</body>

</html>