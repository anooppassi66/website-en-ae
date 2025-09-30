
<div id="response"></div>
      <div class="bg-gray-50 my-12 mx-4 px-4 py-6 [box-shadow:_4px_4px_54px_2px_#0000001A] lg:basis-1/3">
        <form id="emailForm" class="flex flex-col gap-6" onsubmit="onFormSubmit(event)">
          <div class="flex flex-col gap-2">
            <label class="font-outright font-medium text-xs" for="name">Name</label>
            <input class="bg-white rounded-md px-4 py-3 border border-gray-250 shadow-sm font-outright font-normal text-sm text-gray-600 placeholder:text-gray-600 focus:outline-none" placeholder="Your Name" type="text" name="name" id="name" />
          </div>
          <div class="flex flex-col gap-2">
            <label class="font-outright font-medium text-xs" for="email">Email</label>
            <input class="bg-white rounded-md px-4 py-3 border border-gray-250 shadow-sm font-outright font-normal text-sm text-gray-600 placeholder:text-gray-600 focus:outline-none" placeholder="Your Email" type="email" name="email" id="contactEmail" />
          </div>
          <div class="flex flex-col gap-2">
            <label class="font-outright font-medium text-xs" for="contact">Phone number</label>
            <input class="bg-white rounded-md px-4 py-3 border border-gray-250 shadow-sm font-outright font-normal text-sm text-gray-600 placeholder:text-gray-600 focus:outline-none" placeholder="Your Phone Number" type="text" name="contact" id="contact" />
            
          </div>
          <div class="flex flex-col gap-2 mt-6">
            <label class="font-outright font-medium text-xs" for="help">Select Country</label>
            <select id="businessCountries" class="bg-white text-black rounded-md px-4 py-3 border border-gray-250 shadow-sm font-outright font-normal text-sm text-gray-600 placeholder:text-gray-600 focus:outline-none">
              <option value="DXB">Dubai</option>
              <option value="SG">Singapore</option>
            </select>
          </div>
          <button class="bg-blue-light text-white shadow-sm py-4 rounded-lg font-montserrat font-semibold text-sm transition-all duration-300 hover:shadow-xl hover:rounded-lg">Get Started</button>
        </form>        <div id="thanks" class="hidden flex-col gap-12">
          <div class="flex flex-col gap-8 items-center">
            <h2 class="font-montserrat font-bold text-xl">Thank you for contacting us!</h2>
            <span class="font-montserrat font-normal text-sm">We will get back to you within 24hr</span>
          </div>
          <div class="flex justify-center">
            <img src="<?php echo base_url(); ?>assets/images/submitted-check.png" alt="" />
          </div>

        </div>
        </div>
        </div>
        </div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script>
    $(document).ready(function () {
        $('#emailForm').on('submit', function (e) {
            e.preventDefault();

            var options = {
                url: '<?php echo site_url('form/submit'); ?>',
                method: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function (response) {
                    if (response.status === 'success') {
                        console.log(response.message);
                        $('#emailForm')[0].reset();
                    } else if (response.status === 'error') {
                        if (response.errors) {
                            var errors = '';
                            $.each(response.errors, function (key, value) {
                                errors += value + '\n';
                            });
                            console.log(errors);
                        } else {
                            console.log(response.message);
                        }
                    }
                },
                error: function (xhr, status, error) {
                    console.log('An error occurred: ' + error);
                }
            };

            // Perform the AJAX request
            $.ajax(options);
        });
    });
</script>
