<!DOCTYPE html>
<html lang="en">
<?php
foreach ($insightsview->result() as $row) {
	$insight_title = $row->title;
	$meta_title = $row->meta_title;
	$meta_description = $row->meta_description;
	$meta_keywords = $row->meta_keywords;
	$link = $row->link;
	$short = $row->short;
	$insightid = $row->insightid;
	$content = $row->content;
	$coverimg = $row->coverimg;
	$thumbimg = $row->thumbimg;
	$pdfcover = $row->pdfcover;
	$pdf = $row->pdf;
	$day = date("d", strtotime($row->created));
	$month = date("F", strtotime($row->created));
	$year = date("Y", strtotime($row->created));
?>
<?php } ?>

<head>
	<title>
		<?php echo $insight_title; ?>
	</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="<?php echo $meta_description; ?>">
	<meta name="robots" content="" />
	<meta name="keywords" content="" />
	<meta property="og:title" content="<?php echo $meta_title; ?>">
	<meta property="og:description" content="<?php echo $meta_description; ?>">
	<meta property="og:type" content="Insight" />
	<meta property="og:url" content="<?php echo base_url() . 'insights/' . $link; ?>">
	<meta property="og:image"
		content="<?php echo base_url() . 'assets/img/insights/' . $insightid . '/' . $thumbimg; ?>">
	<meta property="twitter:title" content="<?php echo $insight_title; ?>">
	<meta property="twitter:description" content="<?php echo $short; ?>">
	<meta property="twitter:type" content="Insight" />
	<meta property="twitter:url" content="<?php echo base_url() . 'insights/' . $link; ?>">
	<meta property="twitter:image"
		content="<?php echo base_url() . 'assets/img/insights/' . $insightid . '/' . $thumbimg; ?>">
	<meta name="twitter:card" content="summary_large_image">
	<?php include_once ('headlink.php') ?>
	<link rel="canonical" href="<?php echo base_url() . 'insights/' . $link; ?>" />
</head>
<?php include_once ('tawk.php') ?>

<body>
<div
    class="lg:sticky top-0 bg-blue-light text-white z-[60]">
    <?php include_once ('header-light.php') ?>

        <!-- INDEX -->
    </div>

	<div id="downloadMenu"
		class="hidden fixed z-20 bg-gray-100 w-[calc(100vw-2rem)] top-48 ml-4 flex flex-col gap-8 px-4 py-8 lg:w-[40%] lg:top-[10%] lg:ml-[30%] lg:py-16 lg:px-32">
		<h1 class="font-crimson font-semibold text-2.5xl text-center">Fill the details to download the PDF</h1>
		<form class="flex flex-col gap-6" id="downloadForm" onsubmit="return false;">
			<div class="flex flex-col gap-2">
				<label class="font-outright font-medium text-xs" for="name">Name</label>
				<input
					class="bg-white rounded-md px-4 py-3 border border-gray-250 shadow-sm font-outright font-normal text-sm text-gray-600 placeholder:text-gray-600 focus:outline-none"
					placeholder="Your Name" type="text" name="name" id="name" required />
			</div>
			<div class="flex flex-col gap-2">
				<label class="font-outright font-medium text-xs" for="email">Email</label>
				<input
					class="bg-white rounded-md px-4 py-3 border border-gray-250 shadow-sm font-outright font-normal text-sm text-gray-600 placeholder:text-gray-600 focus:outline-none"
					placeholder="Your Email" type="email" name="email" id="email" required />
			</div>

			<button type="button" id="downloadButton"
				class="bg-blue-light text-white shadow-sm py-4 rounded-lg font-montserrat font-semibold text-sm transition-all duration-300 hover:shadow-xl hover:rounded-lg"
				onclick="downloadPDF('<?php echo base_url() . 'assets/img/insights/' . $insightid . '/' . $pdf; ?>')">
				Download
			</button>
			<!-- <button type="submit" id="downloadButton"
				class="bg-blue-light text-white shadow-sm py-4 rounded-lg font-montserrat font-semibold text-sm transition-all duration-300 hover:shadow-xl hover:rounded-lg"
				onclick="downloadPDF('<?php echo base_url() . 'assets/pdfs/' . $insightif . '/' . $pdf; ?>')">
				Download
			</button> -->
		</form>
	</div>

	<!-- Breadcrumb -->
	<div class="flex m-4 gap-2 lg:mx-48">
		<a href="<?php echo base_url(); ?>">
			<button class="flex gap-2 items-center font-outfit font-normal text-xs text-gray-500">Home</button>
		</a>
		<img src="<?php echo base_url(); ?>assets/icons/back-arrow-gray.svg" alt="Back" />
		<a href="<?php echo base_url(); ?>insights">
			<button class="flex gap-2 items-center font-outfit font-normal text-xs text-gray-500">Insights</button>
		</a>
		<img src="<?php echo base_url(); ?>assets/icons/back-arrow-gray.svg" alt="blog" />
		<a href="<?php echo base_url(); ?>insight/<?php echo $link; ?>">
			<button class="flex gap-2 items-center font-outfit font-normal text-xs text-gray-500">
				<?php echo $insight_title; ?>
			</button>
		</a>
	</div>

	<!-- Blog Title -->
	<div class="font-crimson font-semibold text-2xl m-4 lg:text-3xl lg:mx-48"><?php echo $insight_title; ?></div>

	<!-- Social -->
	<div class="flex gap-8 items-center mt-8 mx-4 lg:mx-48">
		<a href="https://twitter.com/intent/tweet?url=<?php echo base_url() . 'insight/' . $link; ?>"
			class="hover:scale-125 transition-all duration-300 cursor-pointer" target="_blank">
			<img src="<?php echo base_url(); ?>assets/logos/twitter-blue.svg" alt="Twitter" />
		</a>

		<a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo base_url() . 'insight/' . $link; ?>"
			class="hover:scale-125 transition-all duration-300 cursor-pointer" target="_blank">
			<img src="<?php echo base_url(); ?>assets/logos/linkedin-blue.svg" alt="LinkedIn" />
		</a>

		<a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo base_url() . 'insight/' . $link; ?>"
			class="hover:scale-125 transition-all duration-300 cursor-pointer" target="_blank">
			<img src="<?php echo base_url(); ?>assets/logos/facebook-blue.svg" alt="Facebook" />
		</a>
<!-- 
		<a href="#" onclick="copyToClipboard('<?php echo base_url() . 'insight/' . $link; ?>'); return false;"
			class="hover:scale-125 transition-all duration-300 cursor-pointer">
			<img src="<?php echo base_url(); ?>assets/logos/link-blue.svg" alt="Copy Link" />
		</a> -->

		<script>
			function copyToClipboard(text) {
				navigator.clipboard.writeText(text)
			}
		</script>
	</div>

	<div class="my-10 mx-4 border-b border-black/20 lg:mx-48"></div>

	<!-- Blog content -->
	<div class="flex flex-col gap-4 px-4 font-outfit font-normal text-base lg:mx-48">
		<img src="<?php echo base_url() . 'assets/img/insights/' . $insightid . '/' . $coverimg; ?>"
		alt="<?php echo $coverimg ?>" alt="" />
		<div class="flex flex-row justify-between">	
		<span class="mt-2"> <?php echo $month . ' ' . $day . ', ' . $year; ?> </span>
			<div class="flex flex-col items-end font-outfit font-normal text-base basis-3/4 lg:justify-center">

			<img src="<?php echo base_url(); ?>assets/logos/pdf-icon.png" id="downloadSection"
					class="w-8 cursor-pointer" alt="Download" />
				<!-- <a id="downloadSection" class=" mr-4 w-fit py-2 flex items-end gap-4 lg:gap-8 px-4 rounded-lg hover:shadow-lg text-blue-light cursor-pointer group transition-all duration-300 hover:bg-blue-light hover:text-white hover:scale-110 hover:shadow-lg group">Download the PDF -->
					
				</a>
			</div>
		</div>
		<div>
			<?php echo $content; ?>
		</div>
	</div>

	<!-- Download -->
	<!-- <div class=" mx-4 flex flex-col items-center my-12 border border-black/15 lg:mx-48 lg:flex-row">
		<div class="flex flex-col ">
			<div class="bg-blue-light p-4 flex lg:p-8">
				<img src="<?php echo base_url(); ?>assets/icons/plane.svg" class="w-6 lg:w-12" alt="" />
			</div>
			<div class="flex overflow-hidden">
				<img src="<?php echo base_url() . 'assets/img/insights/' . $insightid . '/' . $pdfcover; ?>"
					class="w-half" alt="" />
			</div>
		</div>
		<div class="flex flex-col py-12 items-center font-outfit font-normal text-base basis-1/2 lg:justify-center">
			<span>Download the PDF</span>
			<img src="<?php echo base_url(); ?>assets/icons/download.svg" id="downloadSection"
				class="w-8 cursor-pointer" alt="Download" />
		</div>
	</div> -->

	<!-- Desktop Contact us -->
	<div class="hidden lg:flex mx-16 bg-blue-dark mt-16 text-white">
		<div class="basis-1/3 flex flex-col justify-center pl-16">
			<div class="font-crimson font-semibold text-2xl">Contact us today for personalised accounting and legal
				solutions</div>
			<div class="font-outfit font-normal text-sm mt-4">Serving clients across 4 continents</div>
		</div>
		<img src="<?php echo base_url(); ?>assets/images/white-side-design.svg"
			class="h-80 mt-[-2rem] ml-[-10rem] basis-1/3" />
		<div class="basis-1/3 flex justify-center items-center">
			<button
				class="font-outfit font-normal text-base bg-black text-white flex gap-6 items-center py-4 px-12 transition-all duration-300 hover:scale-110 hover:shadow-xl hover:rounded-lg">Schedule
				a Consultation <img src="<?php echo base_url(); ?>assets/icons/right-arrow-white.svg"
					class="w-6" /></button>
		</div>
	</div>



	<!-- Subscribe -->
	<div class="hidden lg:flex lg:w-full lg:px-16 my-12">
	</div>


	<!--================FOOTER =================-->
	<?php include_once ('footer.php') ?>

	<!--================FOOTER END =================-->

	<script type='text/javascript'>
		$(document).ready(function () {
			function hideDownloadMenu() {
				$('#downloadMenu').addClass('hidden');
			}

			$('#downloadSection').on('click', function (e) {
				e.stopPropagation();
				$('#downloadMenu').removeClass('hidden');
			});

			$(document).on('click', function (e) {
				if (!$(e.target).closest('#downloadMenu').length && !$(e.target).is('#downloadSection')) {
					hideDownloadMenu();
				}
			});

			$('#downloadMenu').on('click', function (e) {
				e.stopPropagation();
			});

			function copyToClipboard(text) {
				navigator.clipboard.writeText(text);
			}

			$('a[href^="#"]').on('click', function (e) {
				e.preventDefault();
				copyToClipboard($(this).attr('href'));
			});

			$('#downloadButton').on('click', function (e) {
				e.preventDefault();

				var name = $('#name').val();
				var email = $('#email').val();

				$.ajax({
					type: 'POST',
					url: '<?php echo site_url("insights/download_pdf"); ?>',
					data: {
						name: name,
						email: email
					},
					success: function (response) {
						console.log(response);
					},
					error: function (xhr, status, error) {
						console.error(xhr.responseText);
					}
				});

				hideDownloadMenu();
			});

			$('#contact').on('change keyup', function () {
				var sanitized = $(this).val().replace(/[^0-9]/g, '');
				$(this).val(sanitized);
			});
		});
	</script>
	<script>
		function downloadPDF(pdfUrl) {
			const a = document.createElement('a');
			a.href = pdfUrl;
			a.download = pdfUrl.substring(pdfUrl.lastIndexOf('/') + 1);
			document.body.appendChild(a);
			a.click();
			document.body.removeChild(a);
		}
	</script>





	<!-- Swiper JS -->
	<?php include_once ('bottomlink.php') ?>
</body>

</html>