<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Responsive Subscription Form</title>
    <style>
        /* Default all divs to hidden */
        .section-1, .section-1080, .section-2 {
            display: none;
        }

        /* Show the first div when the screen width is 1440px and above */
        @media (min-width: 1440px) {
            .section-1 {
                display: block;
            }
        }

        /* Show the second div when the screen width is between 1080px and 1440px */
        @media (min-width: 1080px) and (max-width: 1439px) {
            .section-1080 {
                display: block;
            }
        }

        /* Show the third div when the screen width is below 1080px */
        @media (max-width: 1079px) {
            .section-2 {
                display: block;
            }
        }
    </style>
</head>
<body>
    <!-- 1 -->
    <div class="hidden lg:flex lg:w-full lg:px-16 relative section-1">
        <img src="https://imgur.com/RMvmjZX.jpg" alt="Background Image" style="width: 100%; height: auto;">
        <div class="flex mt-8 bg-transparent text-white px-4 items-center lg:basis-1/2 lg:mt-0 absolute lg:left-0">
            <div class="basis-2/3 flex flex-col gap-2 py-14 lg:pl-16">
                <h1 class="font-crimson font-semibold text-xl md:text-lg lg:text-2xl">Subscribe and stay updated on new blogs</h1>
                <h3 class="font-outfit font-normal text-sm md:text-xs">Stay updated about Water & Shark news as it happens</h3>
            </div>
        </div>

        <div class="lg:flex gap-4 items-center bg-transparent py-20 px-8 lg:basis-1/2 lg:flex-col lg:pr-0 lg:items-start lg:justify-center lg:absolute lg:bottom-[-1] lg:right-40">
            <form id="subscription-form-1" class="w-full flex flex-col gap-4 items-start">
                <div class="w-full flex justify-start items-center relative">
                    <input placeholder="Enter your email address" type="email" name="email" id="email-1"
                        class="form-input p-4 text-gray-300 font-outfit font-normal text-lg lg:mt-0" style="width: 600px;" required />
                </div>
                <button type="submit" class="w-full py-4 px-16 mt-4 font-semibold text-sm text-white border border-white font-outfit lg:mt-0 lg:px-20 lg:w-auto transition-all duration-300 hover:bg-blue-dark hover:rounded-lg hover:shadow-xl hover:scale-110">Subscribe</button>
            </form>
        </div>
    </div>

    <!-- 1080 -->
    <div class="hidden lg:flex lg:w-full lg:px-16 relative section-1080">
        <img src="https://imgur.com/RMvmjZX.jpg" alt="Background Image" style="width: 100%; height: auto;">
        <div class="flex mt-6 bg-transparent text-white px-4 items-center lg:basis-1/2 lg:mt-0 absolute lg:left-10">
            <div class="basis-3/4 flex flex-col gap-3 py-10 lg:pl-16">
                <h1 class="font-crimson font-regular text-xl md:text-xl">Subscribe and stay updated on new blogs</h1>
                <h3 class="font-outfit font-normal" style="font-size: 0.65rem;">Stay updated about Water & Shark news as it happens</h3>
            </div>
        </div>

        <div class="lg:flex gap-4 items-center bg-transparent py-8 px-8 lg:basis-1/2 lg:flex-col lg:pr-0 lg:items-start lg:justify-center lg:absolute lg:bottom-[-1] lg:right-20">
            <form id="subscription-form-1" class="w-full flex flex-col gap-4 items-start">
                <div class="w-full flex justify-start items-center relative">
                    <input placeholder="Enter your email address" type="email" name="email" id="email-1"
                        class="form-input p-4 text-gray-300 font-outfit font-normal text-lg lg:mt-0" style="width: 400px;" required />
                </div>
                <button type="submit" class="w-full py-4 px-16 mt-4 font-semibold text-sm text-white border border-white font-outfit lg:mt-0 lg:px-20 lg:w-auto transition-all duration-300 hover:bg-blue-dark hover:rounded-lg hover:shadow-xl hover:scale-110">Subscribe</button>
            </form>
        </div>
    </div>

    <!-- 2 -->
    <div class="lg:flex lg:hidden lg:w-full lg:px-16 section-2">
        <div class="flex mt-8 bg-black text-white px-4 items-center lg:basis-1/2 lg:mt-0">
            <div class="basis-2/3 flex flex-col gap-4 py-8 lg:pl-16">
                <h1 class="font-crimson font-semibold text-xl lg:text-2xl">Subscribe and stay updated on new blogs</h1>
                <h3 class="font-outfit font-normal text-sm">Stay updated about Water & Shark news as it happens</h3>
            </div>
            <img src="<?php echo base_url(); ?>assets/images/white-side-design.svg"
                class="basis-1/3 ml-[-8rem] mt-[-2rem] lg:hidden" alt="" />
            <img src="<?php echo base_url(); ?>assets/images/white-blue-side-design.svg"
                class="hidden lg:block basis-1/3 mt-[-2rem] lg:h-96 " alt="" />
        </div>

        <div class="lg:flex gap-8 items-center bg-blue-light py-8 px-4 lg:basis-1/2 lg:flex-col lg:pr-16 lg:items-start lg:justify-center">
            <form id="subscription-form-2" class="w-full flex flex-col gap-4 items-start">
                <div class="w-full flex justify-start items-center relative">
                    <input placeholder="Enter your email address" type="email" name="email" id="email-2"
                        class="form-input w-full p-4 text-gray-300 font-outfit font-normal text-sm lg:mt-0" required />
                </div>
                <button type="submit" class="w-full p-4 mt-4 font-semibold text-sm text-white border border-white font-outfit lg:mt-0 lg:px-20 lg:w-auto transition-all duration-300 hover:bg-blue-dark hover:rounded-lg hover:shadow-xl hover:scale-110">Subscribe</button>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('form[id^="subscription-form-"]').forEach(function (form) {
                form.addEventListener('submit', function (event) {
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
</body>
</html>
