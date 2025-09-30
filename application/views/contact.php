<!DOCTYPE html>
<html lang="en">

<head>
  <title>Water & Shark Contact Details and Support</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="title" content="Water & Shark Contact Details and Support">
  <meta name="description" content="Contact Water & Shark through online live chat & email or by phone for help and advice to grow your business ">
  <meta name="robots" content="" />
  <meta name="keywords" content="" />
  <link rel="canonical" href="<?php echo base_url(); ?>contact" />
  <?php include_once('headlink.php') ?>



</head>
<?php include_once('tawk.php') ?>

<body>
<div
    class="lg:sticky top-0 bg-blue-light text-white z-[60]">
    <?php include_once ('header-light.php') ?>

        <!-- INDEX -->
    </div>

  <!--================CONTACT START =================-->

  <!-- Contact Title -->
  <div class="lg:flex lg:mx-16 lg:p-16 lg:justify-between">
    <div class="ml-4 mr-20 flex flex-col gap-6 mt-12 lg:ml-16 lg:basis-1/2 lg:justify-center">
      <div class="uppercase bg-blue-500/15 rounded-full text-blue-light font-outfit font-semibold text-2xs px-2 py-1 w-fit lg:font-bold lg:text-sm">Contact Us</div>
      <div class="font-crimson font-bold text-2xl lg:text-5xl">We’d love to hear from you!</div>
      <div class="font-outfit font-normal text-sm text-gray-500 lg:font-medium lg:text-base">Our expert consultants are eager to hear you out. We are here to take your business to next level!</div>
    </div>

    <!-- Contact Form -->
    <form class="bg-gray-50 flex flex-col my-12 mx-4 gap-6 px-4 py-6 [box-shadow:_4px_4px_54px_2px_#0000001A] lg:basis-1/2">
      <div class="flex flex-col gap-2">
        <label class="font-poppins font-medium text-xs" for="name">Name</label>
        <input class="bg-white rounded-md px-4 py-3 border border-gray-250 shadow-sm font-poppins font-normal text-sm text-gray-600 placeholder:text-gray-600" placeholder="Your Name" type="text" name="name" />
      </div>
      <div class="flex flex-col gap-2">
        <label class="font-poppins font-medium text-xs" for="email">Email</label>
        <input class="bg-white rounded-md px-4 py-3 border border-gray-250 shadow-sm font-poppins font-normal text-sm text-gray-600 placeholder:text-gray-600" placeholder="Your Email" type="email" name="email" />
      </div>
      <div class="flex flex-col gap-2">
        <label class="font-poppins font-medium text-xs" for="contact">Phone number</label>
        <input class="bg-white rounded-md px-4 py-3 border border-gray-250 shadow-sm font-poppins font-normal text-sm text-gray-600 placeholder:text-gray-600" placeholder="Your Phone Number" type="text" name="contact" />
    
      </div>
      <div class="flex flex-col gap-2 mt-6">
        <label class="font-poppins font-medium text-xs" for="help">How can we help?</label>
        <textarea class="bg-white rounded-md px-4 py-3 border border-gray-250 shadow-sm font-poppins font-normal text-sm text-gray-600 placeholder:text-gray-600" placeholder="Tell us a little about the project..." rows="4" name="help"></textarea>
      </div>
      <button class="bg-blue-light text-white shadow-sm py-4 rounded-lg font-montserrat font-semibold text-sm transition-all duration-300 hover:shadow-xl hover:rounded-lg">Get Started</button>
    </form>
  </div>

  <!-- Offices -->
  <div class="lg:flex lg:bg-blue-light" id="offices">
    <div class="lg:bg-gray-50 font-montserrat font-semibold text-base mt-12 mb-6 mx-4 lg:m-0 lg:pt-16 lg:pl-16 lg:pr-32 uppercase lg:basis-1/3 lg:text-center">Our Offices</div>

    <div class="bg-gray-50 px-4 py-8 lg:basis-2/3 lg:pt-16 lg:mr-16">
      <?php foreach ($offices as $office) { ?>
      <div class="flex justify-between py-6 border-b border-black/15" id="<?php echo $office->id; ?>Static">
        <h2 class="font-outfit font-medium text-sm"><?php echo $office->region; ?></h2>
        <span class="hidden font-montserrat font-medium text-sm lg:block text-gray-500"><?php echo $office->country; ?></span>
        <div class="flex gap-4 mr-4">
          <h2 class="font-outfit font-normal text-sm">Address</h2>
          <img src="<?php echo base_url(); ?>assets/icons/plus.svg" class="cursor-pointer transition-all duration-300 hover:rotate-180" alt="" data-trigger="expand" data-id="<?php echo $office->id; ?>" />
        </div>
      </div>
      <div class="hidden mt-4 lg:mt-0 flex-col gap-4 pb-12 border-b border-black/15" id="<?php echo $office->id; ?>">
        <div class="flex justify-between lg:pt-6 lg:mr-4">
          <span class="font-outfit font-semibold text-sm"><?php echo $office->region; ?></span>
          <span class="hidden font-montserrat font-medium text-sm lg:block text-gray-500"><?php echo $office->country; ?></span>
          <div class="flex gap-4 text-gray-500">
            <span>Address</span>
            <img src="<?php echo base_url(); ?>assets/icons/cancel.svg" class="cursor-pointer transition-all duration-300 hover:rotate-180" alt="" data-trigger="collapse" data-id="<?php echo $office->id; ?>" />
          </div>
        </div>
        <div class="flex flex-col gap-4 lg:flex-row lg:gap-12">
          <img src="<?php echo base_url(); ?>assets/img/offices/<?php echo $office->image; ?>" alt="" />
          <div class="flex flex-col gap-4 w-full lg:gap-12">
            <div class="flex flex-col gap-4 border-t border-b border-black-15 py-4">
              <h2 class="font-crimson font-semibold text-xl"><?php echo $office->name; ?></h2>
              <?php if($office->email) { ?>
              <div class="flex gap-4">
                <img src="<?php echo base_url(); ?>assets/icons/mail.svg" alt="" />
                <a href="mailto:<?php echo $office->email; ?>" class="text-blue-light font-poppins font-medium text-sm"><?php echo $office->email; ?></a>
              </div>
              <?php } ?>
              <?php if($office->phone) { ?>
              <div class="flex">
                <img src="<?php echo base_url(); ?>assets/icons/mobile.svg" alt="" />
                <a href="<?php echo $office->phone; ?>" class="text-blue-light font-poppins font-medium text-sm"><?php echo $office->phone; ?></a>
              </div>
              <?php } ?>
            </div>
            <h3 class="font-outfit font-normal text-s w-64 m lg:w-96"><?php echo $office->address; ?></h3>
            <?php if($office->maps_link) { ?>
            <a href="<?php echo $office->maps_link; ?>" class="flex gap-4">
              <h3 class="font-outfit font-meduim text-sm">Google Maps</h3>
              <img src="<?php echo base_url(); ?>assets/icons/right-up-arrow.svg" alt="" />
            </a>
            <?php } ?>
          </div>
        </div>
      </div>

      <?php }; ?>
    </div>
  </div>

  <!--================CONTACT END =================-->

  <!--================FOOTER =================-->
  <?php include_once('footer.php') ?>

  <!--================FOOTER END =================-->
  <script>
    $(document).ready(function() {
      window.history.replaceState('', '', window.location.href)
      $('#upload_form').on('submit', function(e) {
        e.preventDefault();

        $.ajax({
          url: "<?php echo base_url(); ?>admin/contactmail",
          method: "POST",
          data: new FormData(this),
          contentType: false,
          cache: false,
          processData: false,
          success: function(data) {
            if (data == "yes") {
              $('#upload_form')[0].reset();
              $("#msg").html('<div class="alert alert-success alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Response sent successfully</strong></div>');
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