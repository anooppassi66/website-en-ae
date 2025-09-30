<!DOCTYPE html>
<html lang="en">

<head>
    <title>Simplifying Business Jargons and Processes</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="title" content="Simplifying Business Jargons and Processes">
    <meta name="description"
        content="waterandshark team shares some Insights tips and tips to simplifying the complex terms and process in easier way ">
    <meta name="robots" content="" />
    <meta name="keywords" content="" />
    <link rel="canonical" href="<?php echo base_url(); ?>insights" />
    <?php include_once('headlink.php') ?>
    <style>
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
    <div class="lg:sticky top-0 bg-blue-light text-white z-[60]">
        <?php include_once('header-light.php') ?>

        <!-- INDEX -->
    </div>
    <!-- Breadcrumb -->
    <div class="flex p-4 gap-2 lg:mx-48">
        <a href="<?php echo base_url(); ?>">
            <button class="flex gap-2 items-center font-outfit font-normal text-xs text-gray-500">Home</button>
        </a>
        <img src="<?php echo base_url(); ?>assets/icons/back-arrow-gray.svg" alt="Back" />
        <a href="<?php echo base_url(); ?>industries">
            <button class="flex gap-2 items-center font-outfit font-normal text-xs text-black">Industries</button>
        </a>

    </div>

    <div
        class="bg-gradient-to-b from-blue-light to-blue-dark text-white px-4 flex flex-col gap-12 mb-16 lg:flex-row lg:justify-between text-center lg:pl-16 lg:pr-0 h-[30rem] lg:h-auto lg:pb-16">
        <div class="flex flex-col gap-8 text-center w-full items-center lg:gap-12">
            <div class="font-crimson font-semibold text-2xl pt-20 lg:text-4xl">Insights</div>
            <div class="border-t border-white w-48"></div>
            <div class="font-outright font-normal text-sm lg:text-base">On important aspects of business</div>
            <h2 class="font-crimson self-start font-semibold text-2xl hidden lg:block">Latest</h2>
            <div id="firstFull" class="hidden lg:flex flex-row gap-4 justify-stretch">

            </div>
        </div>
    </div>

    <div class="hidden my-8 mx-16 lg:block">
        <form class="flex justify-end gap-8">
            <select name="geography" id="geography"
                class="filterinsight p-2 pr-8 text-gray-300 border border-black/20 font-outfit text-sm font-light">
                <option selected value="">Choose a country</option>
                <option value="India">India</option>
                <option value="USA">USA</option>
                <option value="UAE">UAE</option>
                <option value="UK">UK</option>
                <option value="Singapore">Singapore</option>
                <option value="Australia">Australia</option>
                <option value="Canada">Canada</option>
                <option value="Africa">Africa</option>
            </select>
            <select name="month" id="month"
                class="filterinsight p-2 pr-8 text-gray-300 border border-black/20 font-outfit text-sm font-light">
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
            <select name="year" id="year"
                class="filterinsight p-2 pr-8 text-gray-300 border border-black/20 font-outfit text-sm font-light">
                <option selected value="">Choose a year</option>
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

    <div id="firstinsight" class="flex flex-col static mt-[-15rem] mx-4 lg:hidden">

    </div>

    <div id="getinsight" class="flex flex-col mt-8 mx-4 gap-8 lg:mx-16 lg:grid lg:grid-cols-3">

    </div>

    <!--================FOOTER =================-->
    <?php include_once('footer.php') ?>


    <!--================FOOTER END =================-->

    <script type='text/javascript' language='javascript'>
        $(document).ready(function () {
            function loadInsights(page = 1) {
                var country = $('#geography').val();
                var month = $('#month').val();
                var year = $('#year').val();
                $.ajax({
                    url: "<?php echo base_url(); ?>admin/filterinsight",
                    type: 'POST',
                    data: {
                        'geography': country,
                        'month': month,
                        'year': year,
                        'page': page,
                    },
                    dataType: 'JSON',
                    success: function (data) {
                        $('#getinsight').html(data.output);
                        $('#firstinsight').html(data.first);
                        $('#firstFull').html(data.firstFull);

                        // Remove existing pagination before appending the new one
                        $('.pagination-container').remove();

                        // Append the new pagination container
                        $('#getinsight').after(data.pagination);

                        // Text shortening logic
                        $("#getinsight .cut").each(function (i) {
                            len = $(this).text().length;
                            if (len > 108) {
                                $(this).text($(this).text().substr(0, 108) + '...');
                            }
                        });
                    }
                });
            }

            // Initial load
            loadInsights();

            // Pagination click
            $(document).on('click', '.pagination-btn', function (e) {
                e.preventDefault();
                var page = $(this).data('page');
                loadInsights(page);
            });

            $('#geography, #month, #year').change(function () {
                loadInsights();
            });
        });
    </script>

    <script>
        $('.filterinsight').on('change', function () {
            var country = $('#geography').val();
            var month = $('#month').val();
            var year = $('#year').val();
            $.ajax({
                url: "<?php echo base_url(); ?>admin/filterinsight",
                type: 'POST',
                data: {
                    'geography': country,
                    'month': month,
                    'year': year,
                },
                dataType: 'JSON',

                success: function (data) {
                    if (data != '') {
                        $('#getinsight').html('');
                        $('#getinsight').html(data.output);
                        $('#firstinsight').html(data.first);
                        $('#firstFull').html(data.firstFull);
                        $("#getinsight .cut").each(function (i) {
                            len = $(this).text().length;
                            if (len > 108) {
                                $(this).text($(this).text().substr(0, 108) + '…');
                            }
                        });
                    }

                    else {
                        $('#getinsight').html('<div class="col-md-12" style="background-color:white;"><img src="<?php echo base_url(); ?>assets/img/icons/noresult.gif" style="width:60%;margin:0px auto;display:block;"></div>');
                    }
                }
            });

        });

    </script>

    <!-- Swiper JS -->
    <?php include_once('bottomlink.php') ?>
</body>

</html>