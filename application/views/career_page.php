<!DOCTYPE html>
<html lang="en">

<head>
  <title>Waterandshark Careers | New Openings, Culture 💼</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="title" content="Waterandshark Careers | New Openings, Culture 💼">
  <meta name="description"
    content="Know about Waterandshark jobs and careers. Waterandshark opens doors for professional growth and development.">
  <meta name="robots" content="" />
  <meta name="keywords" content="" />
  <link rel="canonical" href="<?php echo base_url(); ?>careers" />
  <?php include_once ('headlink.php') ?>
  <style>
      .active-tab {
        border-bottom: 2px solid #2151ff;
        color: black !important;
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

  <!-- Job Title -->
  <div class="text-center mx-4 items-center my-12 flex flex-col gap-8 lg:mx-32 lg:gap-12">
    <h1 class="font-crimson font-semibold text-2xl lg:text-4xl">
     <?php echo $careerview->title; ?>
    </h1>
    <div class="border-t border-1 w-full border-gray-400/20 mx-4"></div>
  </div>

  <div class="flex flex-col lg:flex-row lg:mx-32 lg:gap-32 mb-12">
    <!-- Info -->
    <div class="flex flex-col mt-8 gap-8 mx-4 lg:basis-1/4">
      <div class="flex flex-col gap-4">
        <h3 class="font-outright font-medium text-xs text-gray-500">Location</h3>
        <h2 class="font-outright font-normal text-sm"> <?php echo $careerview->location; ?></h2>
        <div class="border-t border-1 w-full border-gray-400/20"></div>
      </div>
      <div class="flex flex-col gap-4">
        <h3 class="font-outright font-medium text-xs text-gray-500">Type</h3>
        <h2 class="font-outright font-normal text-sm"> <?php echo $careerview->type; ?></h2>
        <div class="border-t border-1 w-full border-gray-400/20"></div>
      </div>
      <div class="flex flex-col gap-4">
        <h3 class="font-outright font-medium text-xs text-gray-500">Salary</h3>
        <h2 class="font-outright font-normal text-sm"> <?php echo $careerview->salary; ?></h2>
        <div class="border-t border-1 w-full border-gray-400/20"></div>
      </div>
      <div class="flex flex-col gap-4">
        <h3 class="font-outright font-medium text-xs text-gray-500">Department</h3>
        <h2 class="font-outright font-normal text-sm"> <?php echo $careerview->department; ?></h2>
        <div class="border-t border-1 w-full border-gray-400/20"></div>
      </div>
    </div>

    <!-- Description & Form -->
    <div class="flex flex-col gap-8 mx-4 mt-12 lg:basis-3/4">
      <div class="flex flex col">
        <div class="flex lg:w-fit gap-12">
          <button role="tab" id="overview"
            class="text-start basis-1/2 py-4 font-outright font-medium text-sm text-gray-500 lg:pr-48 active-tab">Overview</button>
          <button role="tab" id="application"
            class="text-start basis-1/2 py-4 font-outright font-medium text-sm text-gray-500 lg:pr-48">Application</button>
        </div>
      </div>

      <!-- Overview -->
      <div class="flex flex-col gap-8 lg:flex-row lg:basis-2/3 lg:gap-24 lg:items-center" data-tab-id="overview">
        <div class="flex flex-col">
          <div class="flex flex-col gap-4 mt-8">
            <h2 class="font-outright font-medium text-sm">Job Description</h2>
            <span class="font-outright font-normal text-xs mx-8">
              <?php echo $careerview->description; ?>
            </span>
          </div>
          <div class="flex flex-col gap-4 mt-8">
            <h2 class="font-outright font-medium text-sm">Qualifications</h2>
            <span class="font-outright font-normal text-sm mx-8">
              <?php echo $careerview->qualification; ?>
            </span>
          </div>
        </div>
        <div class="flex gap-8 basis-1/4 lg:basis-1/3 h-auto lg:flex-col">
          <button
            class="apply-now bg-blue-light text-white font-outfit font-normal text-xs min-w-28 basis-1/2 py-4 lg:text-sm transition-all duration-300 hover:scale-110 hover:shadow-xl hover:rounded-lg">Apply
            Now</button>
          <button shareLink="<?php echo base_url() . "career-details/" . $careerview->link; ?>"
                  shareTitle="<?php echo $careerview->title; ?>"
            class="share-btn border border-black font-outfit font-normal text-xs min-w-28 basis-1/2 py-4 flex gap-4 items-center justify-center lg:text-sm transition-all duration-300 hover:scale-110 hover:shadow-xl hover:rounded-lg">
            <span>Share</span>
            <img src="<?php echo base_url(); ?>assets/icons/share.svg" alt="" />
          </button>
        </div>
      </div>

      <!-- Application -->
      <form class="flex flex-col gap-8 hidden lg:w-2/3" data-tab-id="application">
        <div class="flex flex-col gap-2">
          <label class="font-outright font-medium text-xs" for="name">Name</label>
          <input
            class="bg-white rounded-md px-4 py-3 border border-gray-250 shadow-sm font-outright font-normal text-sm text-gray-600 placeholder:text-gray-600"
            placeholder="Your Name" type="text" name="name" />
        </div>
        <div class="flex flex-col gap-2">
          <label class="font-outright font-medium text-xs" for="email">Email</label>
          <input
            class="bg-white rounded-md px-4 py-3 border border-gray-250 shadow-sm font-outright font-normal text-sm text-gray-600 placeholder:text-gray-600"
            placeholder="Your Email" type="email" name="email" />
        </div>
        <div class="flex flex-col gap-2">
          <label class="font-outright font-medium text-xs" for="contact">Phone number</label>
          <input
            class="bg-white rounded-md px-4 py-3 border border-gray-250 shadow-sm font-outright font-normal text-sm text-gray-600 placeholder:text-gray-600"
            placeholder="Your Phone Number" type="text" name="contact" />
          
        </div>
        <div class="flex flex-col gap-2 mt-6 cursor-pointer" ondrop="dropHandler(event);"
          ondragover="dragOverHandler(event);" ondragleave="dragLeaveHandler(event);">
          <label class="font-outright font-medium text-xs" for="resume">Upload your resume *</label>
          <input type="file" name="resume" id="resume" class="hidden"
            accept="image/png, image/jpg, image/jpeg, image/svg" />
          <div
            class="flex flex-col items-center h-96 text-center border border-gray-250 rounded-lg justify-center gap-4"
            onclick="handleUpload()" id="drop_zone">
            <img src="<?php echo base_url(); ?>assets/icons/upload.svg" alt="" />
            <h3 class="font-outright font-medium text-sm text-gray-500">Drop your file here or <span
                class="font-semibold">browse</span></h3>
            <h3 class="font-outright font-normal text-sm text-blue-light">Support PNG, JPG and SVG files</h3>
          </div>
        </div>
        <button
          class="bg-blue-light text-white shadow-sm py-4 rounded-lg font-montserrat font-semibold text-sm transition-all duration-300 hover:scale-110 hover:shadow-xl">Submit</button>
      </form>
    </div>
  </div>
  <!--================FOOTER =================-->
  <?php include_once ('footer.php') ?>
  <script>
      $('.share-btn').on("click", (e) => {
      if (navigator.share) {
        navigator.share({
          title: e.currentTarget.attributes.shareTitle.value,
          url: e.currentTarget.attributes.sharelink.value,
        })
          .then(() => console.log('Successful share'))
          .catch((error) => console.log('Error sharing', error));
      } else {

        var input = document.createElement('input');
        input.setAttribute('value', e.currentTarget.attributes.sharelink.value);
        document.body.appendChild(input);
        input.select();
        var result = document.execCommand('copy');
        document.body.removeChild(input);

      }
    });
    $('.apply-now').on("click", (e) => {
      $('#application').click();
    });

    $(document).ready(function () {
      window.history.replaceState('', '', window.location.href)
      $('#upload_form').on('submit', function (e) {
        e.preventDefault();

        $.ajax({
          url: "<?php echo base_url(); ?>admin/careermail",
          method: "POST",
          data: new FormData(this),
          contentType: false,
          cache: false,
          processData: false,
          success: function (data) {
            if (data == "yes") {
              $('#upload_form')[0].reset();
              $("#msg").html('<div class="alert alert-success alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Response sent successfully</strong></div>');
              setTimeout(function () {
                $(".alert").fadeTo(100, 0).slideUp(100, function () {
                  $(this).remove();
                });
              }, 2000);


            } else {
              $("#msg").html('<div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Something went wrong!</strong></div>');
              setTimeout(function () {
                $(".alert").fadeTo(100, 0).slideUp(100, function () {
                  $(this).remove();
                });
              }, 2000);
            }
          }
        });

      }
      );
      $('#upload_form1').on('submit', function (e) {
        e.preventDefault();

        $.ajax({
          url: "<?php echo base_url(); ?>admin/careermail",
          method: "POST",
          data: new FormData(this),
          contentType: false,
          cache: false,
          processData: false,
          success: function (data) {
            if (data == "yes") {
              $('#upload_form')[0].reset();
              $("#msg").html('<div class="alert alert-success alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Response sent successfully</strong></div>');
              setTimeout(function () {
                $(".alert").fadeTo(100, 0).slideUp(100, function () {
                  $(this).remove();
                });
              }, 2000);


            } else {
              $("#msg").html('<div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Something went wrong!</strong></div>');
              setTimeout(function () {
                $(".alert").fadeTo(100, 0).slideUp(100, function () {
                  $(this).remove();
                });
              }, 2000);
            }
          }
        });

      }
      );
    });

  </script>
  <!--================FOOTER END =================-->
  <?php include_once ('bottomlink.php') ?>
</body>

</html>