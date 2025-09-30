<!DOCTYPE html>
<html lang="en">

<head>
  <title>About Us - Water and Shark: Global Consulting Firm</title>
  <meta charset="utf-8">
  <meta title="About Us - Water and Shark: Global Consulting Firm">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Discover the essence of Water and Shark - our commitment to excellence and expertise in consulting services.">
  <meta name="robots" content="" />
  <meta name="keywords" content="" />
  <link rel="canonical" href="<?php echo base_url(); ?>about" />
  <?php include_once('headlink.php') ?>
</head>
<?php include_once('tawk.php') ?>

<body>

<div
    class="lg:sticky top-0 bg-blue-light text-white z-[60]">
    <?php include_once ('header-light.php') ?>

        <!-- INDEX -->
    </div>

  <!--================ABOUT START =================-->
  <!-- Breadcrumb -->
  <div class="flex m-4 gap-2 lg:mx-48">
    <a href="<?php echo base_url(); ?>">
      <button class="flex gap-2 items-center font-outfit font-normal text-xs text-gray-500">Home</button>
    </a>
    <img src="<?php echo base_url(); ?>assets/icons/back-arrow-gray.svg" alt="Back" />
    <a href="<?php echo base_url(); ?>about">
      <button class="flex gap-2 items-center font-outfit font-normal text-xs text-gray-500">About</button>
    </a>
    <img src="<?php echo base_url(); ?>assets/icons/back-arrow-gray.svg" alt="Back" />
    <a href="<?php echo base_url(); ?>about/our-people">
      <button class="flex gap-2 items-center font-outfit font-normal text-xs text-gray-500">Key People</button>
    </a>

  </div>


  <!-- Banner -->
  <div class="lg:flex  w-full">
    <div class="bg-black w-full text-white px-4 flex flex-col gap-12 mb-16 lg:flex-row lg:justify-between lg:pl-16 lg:pr-0 ">
      <div class="flex flex-col lg:justify-center gap-12">
        <span class="font-outfit font-normal text-sm bg-blue-light px-6 py-2 mt-12 w-fit lg:text-base">Who we are</span>
        <div class="font-crimson font-semibold text-2xl lg:text-4xl">Key People</div>
      </div>
      <img src="<?php echo base_url(); ?>assets/images/key-people.jpg" class="mb-[-4rem] lg:h-[60vh] lg:mt-20" alt="" />
    </div>
  </div>

  <!-- People -->
  <div class="grid grid-cols-2 gap-4 mx-4 lg:mx-16 lg:grid-cols-4 lg:gap-12 mt-20">
    <?php foreach ($keypeople as $person) { ?>
        <div class="basis-1/2 mb-4 lg:basis-1/4 flex flex-col" <?php if($person->description != null) { echo 'data-id="key-people-'.$person->id.'"';} ?>>
            <img src="<?php echo base_url(); ?>assets/img/about/team/<?php echo $person->image; ?>" alt="" class="cursor-pointer" <?php if($person->description != null) { echo 'data-id="key-people-'.$person->id.'"';} ?> />
            <div class="bg-black py-4 text-white flex flex-col  px-4" style="height: 135px;" <?php if($person->description != null) { echo 'data-id="key-people-'.$person->id.'"';} ?>>
                <h2 class="font-crimson font-semibold text-sm"><?php echo $person->name; ?></h2>
                <h3 class="font-outfit font-light text-2xs"><?php echo $person->designation; ?></h3>
            </div>
            <!-- Modal with translucent background -->
            <div id="key-people-<?php echo $person->id; ?>" class="z-30 p-4 fixed inset-0 bg-black bg-opacity-50 overflow-auto hidden w-full h-full flex justify-center items-center" aria-role="modal">
            <div class="max-h-[80%] p-4 bg-white p-4 lg:p-8 rounded-lg  lg:max-w-[60%] overflow-auto" style="contain:content">
            <img src="<?php echo base_url(); ?>assets/icons/close.svg" alt="" aria-role="cancel" class="fixed right-4 bg-gray-100 h-8 w-8 rounded-full w-4 cursor-pointer lg:hidden z-40" />
                <div class="relative flex flex-col lg:flex-row">
                    <div class="flex flex-col w-full lg:w-1/3">
                        <img src="<?php echo base_url(); ?>assets/img/about/team/<?php echo $person->image; ?>" alt="" class="w-full lg:h-64" />
                        
                        <img src="<?php echo base_url(); ?>assets/icons/close.svg" alt="" aria-role="cancel" class="hidden mt-4 mr-4 absolute top-2 right-[1%] w-4 cursor-pointer lg:block" />
                        <div class="bg-black flex flex-col gap-4 text-white px-4 py-2 lg:py-0 lg:justify-center" >
                            <h3 class="font-crimson font-semibold text-base"><?php echo $person->name; ?></h3>
                            <h4 class="font-outfit font-normal text-xs"><?php echo $person->designation; ?></h4>
                        </div>
                    </div>
                    
                    <div class="font-outfit font-normal text-xs px-4 py-2 max-h-48 lg:w-2/3 h-full lg:max-h-none item-center justify-center lg:flex-col lg:px-12 lg:h-[22rem] lg:bg-white lg:py-12">
                        <?php echo $person->description; ?>
                        <br><br>
                    </div>
                </div>
               </div>
            </div>
        </div>
    <?php } ?>
</div>



  <!-- Contact Section -->
  <?php include_once('contact-section.php') ?>


  <!--================ABOUT END =================-->
  <?php include_once('footer.php') ?>

  <script>
    $(document).ready(function() {
      window.history.replaceState('', '', window.location.href)
      $('#upload_form').on('submit', function(e) {
        e.preventDefault();

        $.ajax({
          url: "<?php echo base_url(); ?>admin/memberfirmmail",
          method: "POST",
          data: new FormData(this),
          contentType: false,
          cache: false,
          processData: false,
          success: function(data) {
            if (data == "yes") {
              $('#upload_form')[0].reset();
              $("#msg").html('<div class="alert alert-success alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Response send successfully</strong></div>');
              setTimeout(function() {
                $(".alert").fadeTo(100, 0).slideUp(100, function() {
                  $(this).remove();
                });
              }, 2000);


            } else {
              $("#msg").html('<div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Something went wrong!</strong></div>');
              setTimeout(function() {
                $(".alert").fadeTo(100, 0).slideUp(100, function() {
                  $(this).remove();
                });
              }, 2000);
            }
          }
        });

      });
    });
  </script>


  <?php include_once('bottomlink.php') ?>
</body>

</html>