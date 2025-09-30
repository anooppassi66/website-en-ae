<!DOCTYPE html>
<html lang="en">

<head>
  <title>About Us - Water & Shark: Global Consulting Firm</title>
  <meta charset="utf-8">
  <meta title="About Us - Water & Shark: Global Consulting Firm">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Discover the essence of Water & Shark - our commitment to excellence and expertise in consulting services.">
  <meta name="robots" content="" />
  <meta name="keywords" content="" />
  <link rel="canonical" href="<?php echo base_url(); ?>about" />
  <?php include_once('headlink.php') ?>
</head>
<?php include_once('tawk.php') ?>

<body>

  <div class="lg:sticky top-0 bg-blue-light text-white z-[60]">
    <?php include_once('header-light.php') ?>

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
    <a href="<?php echo base_url(); ?>about/purpose-vision-values">
      <button class="flex gap-2 items-center font-outfit font-normal text-xs text-gray-500">Mission, Purpose, Vision & Values</button>
    </a>

  </div>

  <!-- Banner -->
  <div class="lg:flex w-full">
    <div class="bg-black w-full text-white px-4 flex flex-col gap-12 mb-16 lg:flex-row lg:justify-between lg:pl-16 lg:pr-0">
      <div class="flex flex-col lg:justify-center gap-12">
        <h1 class="font-crimson font-semibold text-2.5xl lg:text-4xl">Mission, Purpose, Vision & Values</h1>
        <div class="font-outfit font-normal text-base lg:pb-16">
        At Water & Shark, we embody a unique blend of expertise in legal, tax, audit, and advisory services, committed to guiding our clients through complex challenges.
</div>
      </div>
      <img src="<?php echo base_url(); ?>assets/images/purpose-vision.jpg" class="mb-[-4rem] lg:h-[60vh] lg:mt-20" alt="" />
    </div>
  </div>

  <div class="mx-4 flex flex-col gap-8 lg:m-16 sm:mt-20">
    <div class="flex flex-col gap-8 lg:flex-row">

      <div class="bg-gray-100 px-4 py-8 flex-1">
        <h2 class="font-crimson font-semibold text-2.5xl">Mission</h2>
        <div class="border-t border-2 border-blue-light my-6"></div>
        <div class="text-gray-300 font-outfit font-normal text-sm lg:text-base">To empower businesses and individuals with exceptional legal and advisory services through integrity and accountability.

        </div>
      </div>
      <!-- Purpose -->
      <div class="bg-gray-100 px-4 py-8 flex-1">
        <h2 class="font-crimson font-semibold text-2.5xl">Purpose</h2>
        <div class="border-t border-2 border-blue-light my-6"></div>
        <div class="text-gray-300 font-outfit font-normal text-sm lg:text-base">To drive success for our clients by navigating them toward a prosperous future.</div>
      </div>



    </div>
    <!-- Values -->
    <div class="bg-gray-100 px-4 py-8">
      <h2 class="font-crimson font-semibold text-2.5xl">Vision & Values</h2>
      <div class="border-t border-2 border-blue-light my-6"></div>
      <div class="text-gray-300 font-outfit font-normal text-sm lg:text-base flex flex-col gap-4 lg:gap-0 lg:flex-row lg:flex-wrap">
        <span class="basis-1/2 mb-8">
          <h2 class="font-outfit font-semibold text-base text-blue-light my-4">Integrity</h2>
          <ul class="list-disc px-4">
            <li>
            We instill honesty and transparency in every service we provide.
            </li>
          </ul>
        </span>
        <span class="basis-1/2 mb-8">
          <h2 class="font-outfit font-semibold text-base text-blue-light my-4">Accountability</h2>
          <ul class="list-disc px-4">
            <li>
            We take full responsibility for each task entrusted to us.
            </li>
          </ul>
        </span>
        <span class="basis-1/2 mb-8">
          <h2 class="font-outfit font-semibold text-base text-blue-light my-4">Diligence</h2>
          <ul class="list-disc px-4">
            <li>
            We manage tasks with meticulous attention to detail.
            </li>
          </ul>
        </span>
        <span class="basis-1/2 mb-8">
          <h2 class="font-outfit font-semibold text-base text-blue-light my-4">Perseverance</h2>
          <ul class="list-disc px-4">
            <li>
            Our unwavering efforts focus on our clients' betterment.
            </li>
          </ul>
        </span>
        <span class="basis-1/2 mb-8">
          <h2 class="font-outfit font-semibold text-base text-blue-light my-4">Building Connections</h2>
          <ul class="list-disc px-4">
            <li>
            We strive to cultivate a thriving and impactful business community.

            </li>
          </ul>
        </span>
        <span class="basis-1/2 mb-8">
          <h2 class="font-outfit font-semibold text-base text-blue-light my-4">Guidance</h2>
          <ul class="list-disc px-4">
            <li>
            As sharks of the global waters, we navigate you toward a better tomorrow.

            </li>
          </ul>
        </span>
      </div>
    </div>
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