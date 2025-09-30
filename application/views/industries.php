<!DOCTYPE html>
<html lang="en">

<head>
    <title>Consulting for 20+ Industries | Waterandshark</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="title" content="Consulting for 20+ Industries | Waterandshark">
    <meta name="description"
        content="With more than 10 Years of experience across 20 industries, Water And Shark- offers proven solutions for all your industry-specific needs.">
    <meta name="robots" content="" />
    <meta name="keywords" content="" />
    <link rel="canonical" href="<?php echo base_url(); ?>industries" />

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
            <button class="flex gap-2 items-center font-outfit font-normal text-xs text-black">Industries</button>
        </a>
        
    </div>

    <!-- Banner -->
    <div
        class="bg-gradient-to-b from-blue-light to-blue-dark text-white px-4 flex flex-col gap-12 mb-16 lg:flex-row lg:justify-between lg:pl-16 lg:pr-0">
        <div class="flex flex-col justify-center gap-12">
            <h1 class="font-crimson font-semibold text-2xl pt-20 lg:text-2xl">Serving Businesses in 20+ Industries
            </h1>
            <div class="font-outfit font-normal text-sm lg:pb-16 lg:text-base">We offer a wide range of services to help
                businesses in 12 countries achieve their goals</div>
            <!-- <button
                class="bg-white py-3 font-normal text-base text-black transition-all duration-300 hover:bg-blue-light hover:scale-105 hover:text-white hover:rounded-lg hover:shadow-md lg:w-fit lg:py-4 lg:px-12">Contact
                Us</button> -->
        </div>
        <img src="<?php echo base_url(); ?>assets/images/home-header-11.jpg" class="mb-[-4rem] lg:h-[60vh] lg:mt-20" alt="" />
    </div>

    <!-- Industries -->
    <div class="flex flex-col mx-4 mt-36 mb-12 gap-8 lg:grid lg:grid-cols-3 lg:mx-16 lg:gap-12">
        
        <?php foreach ($industries as $industry) { ?>
        <a href="<?php echo base_url(); ?>industries/<?php echo $industry->industry; ?>"
            class="border border-black/20 flex flex-col gap-4 py-8 px-4 cursor-pointer transition-all duration-300 hover:scale-105 hover:shadow-md hover:rounded-xl hover:border-blue-light lg:py-12 lg:px-12 lg:gap-8">
            <img src="<?php echo base_url(); ?>assets/<?php echo $industry->icon; ?>" class="w-8" alt="" />
            <h3 class="font-crimson font-semibold text-base"><?php echo $industry->industry_display_name; ?></h3>
            <span class="font-outfit font-light text-sm"><?php echo $industry->industry_tagline; ?></span>
        </a>

        <?php } ?>
        <!-- <div
            class="border border-black/20 flex flex-col gap-4 py-8 px-4 cursor-pointer transition-all duration-300 hover:scale-105 hover:shadow-md hover:rounded-xl hover:border-blue-light lg:py-12 lg:px-12 lg:gap-8">
            <img src="<?php echo base_url(); ?>assets/icons/bank.svg" class="w-8" alt="" />
            <h3 class="font-outfit font-semibold text-base">Asset Wealth Management</h3>
            <span class="font-outfit font-light text-sm">Elevating Asset & Wealth Management to New Heights: Tailored
                Excellence, Strategic Insights, and Sustainable Growth Solutions for Industry Clients in a Rapidly
                Evolving and Digitally Transforming Landscape.</span>
        </div>
        <div
            class="border border-black/20 flex flex-col gap-4 py-8 px-4 cursor-pointer transition-all duration-300 hover:scale-105 hover:shadow-md hover:rounded-xl hover:border-blue-light lg:py-12 lg:px-12 lg:gap-8">
            <img src="<?php echo base_url(); ?>assets/icons/money.svg" class="w-8" alt="" />
            <h3 class="font-outfit font-semibold text-base">Banking Capital Markets</h3>
            <span class="font-outfit font-light text-sm">Delivering reliable financial audits, risk consulting,
                regulatory compliance, strategic advice and more for banking capital markets institutions.</span>
        </div>
        <div
            class="border border-black/20 flex flex-col gap-4 py-8 px-4 cursor-pointer transition-all duration-300 hover:scale-105 hover:shadow-md hover:rounded-xl hover:border-blue-light lg:py-12 lg:px-12 lg:gap-8">
            <img src="<?php echo base_url(); ?>assets/icons/cart.svg" class="w-8" alt="" />
            <h3 class="font-outfit font-semibold text-base">Consumer Retail</h3>
            <span class="font-outfit font-light text-sm">Transform your consumer retail business with our comprehensive
                services: technology, supply chain, growth, tax, risk, IT, project management, compliance and
                more.</span>
        </div>
        <div
            class="border border-black/20 flex flex-col gap-4 py-8 px-4 cursor-pointer transition-all duration-300 hover:scale-105 hover:shadow-md hover:rounded-xl hover:border-blue-light lg:py-12 lg:px-12 lg:gap-8">
            <img src="<?php echo base_url(); ?>assets/icons/chemical.svg" class="w-8" alt="" />
            <h3 class="font-outfit font-semibold text-base">Chemicals</h3>
            <span class="font-outfit font-light text-sm">Comprehensive services for the chemicals industry: market
                research, forecasting, process auditing, techno-economic research, strategic support, and M&A
                assistance.</span>
        </div>
        <div
            class="border border-black/20 flex flex-col gap-4 py-8 px-4 cursor-pointer transition-all duration-300 hover:scale-105 hover:shadow-md hover:rounded-xl hover:border-blue-light lg:py-12 lg:px-12 lg:gap-8">
            <img src="<?php echo base_url(); ?>assets/icons/government.svg" class="w-8" alt="" />
            <h3 class="font-outfit font-semibold text-base">Government Public Services</h3>
            <span class="font-outfit font-light text-sm">Empowering government and public services with strategic IT
                assessment, risk management, performance improvement, fraud prevention, financial solutions and
                more.</span>
        </div>
        <div
            class="border border-black/20 flex flex-col gap-4 py-8 px-4 cursor-pointer transition-all duration-300 hover:scale-105 hover:shadow-md hover:rounded-xl hover:border-blue-light lg:py-12 lg:px-12 lg:gap-8">
            <img src="<?php echo base_url(); ?>assets/icons/health.svg" class="w-8" alt="" />
            <h3 class="font-outfit font-semibold text-base">Healthcare Lifescience</h3>
            <span class="font-outfit font-light text-sm">Strategy, operations and process improvement, analytics,
                reimbursement advisory, compliance, IT selection, restructuring, transaction support, tax planning,
                audit, OR/ED transformation and more.</span>
        </div>
        <div
            class="border border-black/20 flex flex-col gap-4 py-8 px-4 cursor-pointer transition-all duration-300 hover:scale-105 hover:shadow-md hover:rounded-xl hover:border-blue-light lg:py-12 lg:px-12 lg:gap-8">
            <img src="<?php echo base_url(); ?>assets/icons/room-service.svg" class="w-8" alt="" />
            <h3 class="font-outfit font-semibold text-base">Hospitality & Leisure</h3>
            <span class="font-outfit font-light text-sm">Comprehensive services for the hospitality leisure industry:
                audit, taxation, performance improvement, transaction support, forensic analysis, valuation, risk
                analysis, marketing plan development and more.</span>
        </div>
        <div
            class="border border-black/20 flex flex-col gap-4 py-8 px-4 cursor-pointer transition-all duration-300 hover:scale-105 hover:shadow-md hover:rounded-xl hover:border-blue-light lg:py-12 lg:px-12 lg:gap-8">
            <img src="<?php echo base_url(); ?>assets/icons/industry.svg" class="w-8" alt="" />
            <h3 class="font-outfit font-semibold text-base">Industrial Manufacturing</h3>
            <span class="font-outfit font-light text-sm">Empowering industrial manufacturing with audit, tax planning,
                operational efficiency, due diligence, globalization, customer strategy, technology advisory, and
                workforce analytics.</span>
        </div>
        <div
            class="border border-black/20 flex flex-col gap-4 py-8 px-4 cursor-pointer transition-all duration-300 hover:scale-105 hover:shadow-md hover:rounded-xl hover:border-blue-light lg:py-12 lg:px-12 lg:gap-8">
            <img src="<?php echo base_url(); ?>assets/icons/bridge.svg" class="w-8" alt="" />
            <h3 class="font-outfit font-semibold text-base">Infrastructure</h3>
            <span class="font-outfit font-light text-sm">Compliance, digital strategies, risk management, operational
                optimization, maximize ownership and stakeholder value, audit, tax, M&A, sustainable growth and
                more.</span>
        </div>
        <div
            class="border border-black/20 flex flex-col gap-4 py-8 px-4 cursor-pointer transition-all duration-300 hover:scale-105 hover:shadow-md hover:rounded-xl hover:border-blue-light lg:py-12 lg:px-12 lg:gap-8">
            <img src="<?php echo base_url(); ?>assets/icons/tv.svg" class="w-8" alt="" />
            <h3 class="font-outfit font-semibold text-base">Media</h3>
            <span class="font-outfit font-light text-sm">Funding access, M&A expertise, strategic advisory, tax
                services, IP valuation, international mobility, fraud resilience, finance transformation and
                more.</span>
        </div>
        <div
            class="border border-black/20 flex flex-col gap-4 py-8 px-4 cursor-pointer transition-all duration-300 hover:scale-105 hover:shadow-md hover:rounded-xl hover:border-blue-light lg:py-12 lg:px-12 lg:gap-8">
            <img src="<?php echo base_url(); ?>assets/icons/mining.svg" class="w-8" alt="" />
            <h3 class="font-outfit font-semibold text-base">Mining</h3>
            <span class="font-outfit font-light text-sm">Comprehensive solutions for the mining industry: tax strategy,
                audit, transaction advisory, financial advisory, outsourced accounting, risk advisory, technology
                support and more.</span>
        </div>
        <div
            class="border border-black/20 flex flex-col gap-4 py-8 px-4 cursor-pointer transition-all duration-300 hover:scale-105 hover:shadow-md hover:rounded-xl hover:border-blue-light lg:py-12 lg:px-12 lg:gap-8">
            <img src="<?php echo base_url(); ?>assets/icons/barrel.svg" class="w-8" alt="" />
            <h3 class="font-outfit font-semibold text-base">Oil Gas</h3>
            <span class="font-outfit font-light text-sm">Complete oil and gas solutions: tax strategy, financial
                advisory, transactions, outsourced accounting, risk advisory, technology support, and comprehensive
                advisory services.</span>
        </div>
        <div
            class="border border-black/20 flex flex-col gap-4 py-8 px-4 cursor-pointer transition-all duration-300 hover:scale-105 hover:shadow-md hover:rounded-xl hover:border-blue-light lg:py-12 lg:px-12 lg:gap-8">
            <img src="<?php echo base_url(); ?>assets/icons/power.svg" class="w-8" alt="" />
            <h3 class="font-outfit font-semibold text-base">Power Utilities</h3>
            <span class="font-outfit font-light text-sm">Tax strategy, audit, transaction consulting, risk management,
                financial advisory, outsourced accounting, business technology and more.</span>
        </div>
        <div
            class="border border-black/20 flex flex-col gap-4 py-8 px-4 cursor-pointer transition-all duration-300 hover:scale-105 hover:shadow-md hover:rounded-xl hover:border-blue-light lg:py-12 lg:px-12 lg:gap-8">
            <img src="<?php echo base_url(); ?>assets/icons/pie-chart.svg" class="w-8" alt="" />
            <h3 class="font-outfit font-semibold text-base">Private Equity</h3>
            <span class="font-outfit font-light text-sm">Tailored Solutions for Private Equity Triumph: Unleashing
                Growth, Creating Lasting Value, and Maximizing Strategic Investments in Dynamic Markets through Expert
                Guidance and Unmatched Industry Insight.</span>
        </div>
        <div
            class="border border-black/20 flex flex-col gap-4 py-8 px-4 cursor-pointer transition-all duration-300 hover:scale-105 hover:shadow-md hover:rounded-xl hover:border-blue-light lg:py-12 lg:px-12 lg:gap-8">
            <img src="<?php echo base_url(); ?>assets/icons/leaf.svg" class="w-8" alt="" />
            <h3 class="font-outfit font-semibold text-base">Renewables</h3>
            <span class="font-outfit font-light text-sm">Tax strategy, financial advisory, transaction consulting,
                outsourced accounting, risk advisory, business technology consulting and more.</span>
        </div>
        <div
            class="border border-black/20 flex flex-col gap-4 py-8 px-4 cursor-pointer transition-all duration-300 hover:scale-105 hover:shadow-md hover:rounded-xl hover:border-blue-light lg:py-12 lg:px-12 lg:gap-8">
            <img src="<?php echo base_url(); ?>assets/icons/building.svg" class="w-8" alt="" />
            <h3 class="font-outfit font-semibold text-base">Real Estate</h3>
            <span class="font-outfit font-light text-sm">Unlocking Real Estate Potential: Strategic Solutions, Tax
                Efficiency, and Comprehensive Support for Optimizing Investments and Navigating the Complexities of the
                Ever-Evolving Real Estate Industry.</span>
        </div>
        <div
            class="border border-black/20 flex flex-col gap-4 py-8 px-4 cursor-pointer transition-all duration-300 hover:scale-105 hover:shadow-md hover:rounded-xl hover:border-blue-light lg:py-12 lg:px-12 lg:gap-8">
            <img src="<?php echo base_url(); ?>assets/icons/technology.svg" class="w-8" alt="" />
            <h3 class="font-outfit font-semibold text-base">Technology</h3>
            <span class="font-outfit font-light text-sm">With a deep understanding of cutting-edge AI, Generative AI,
                and other internet technologies, our consultants empower Unicorn startups to stay ahead in the
                ever-evolving tech landscape.</span>
        </div>
        <div
            class="border border-black/20 flex flex-col gap-4 py-8 px-4 cursor-pointer transition-all duration-300 hover:scale-105 hover:shadow-md hover:rounded-xl hover:border-blue-light lg:py-12 lg:px-12 lg:gap-8">
            <img src="<?php echo base_url(); ?>assets/icons/mobile.svg" class="w-8" alt="" />
            <h3 class="font-outfit font-semibold text-base">Telecommunication</h3>
            <span class="font-outfit font-light text-sm">M&A, IP and transfer pricing, revenue recognition, data
                security, supply chain management, tax efficiency, talent attraction, regulatory compliance, best
                practice benchmarking, success measurement and more.</span>
        </div>
        <div
            class="border border-black/20 flex flex-col gap-4 py-8 px-4 cursor-pointer transition-all duration-300 hover:scale-105 hover:shadow-md hover:rounded-xl hover:border-blue-light lg:py-12 lg:px-12 lg:gap-8">
            <img src="<?php echo base_url(); ?>assets/icons/transporter.svg" class="w-8" alt="" />
            <h3 class="font-outfit font-semibold text-base">Transport Logistics</h3>
            <span class="font-outfit font-light text-sm">Comprehensive expertise in transport logistics: airlines,
                airports, logistics, post, rail, roads, shipping, ports, and more. Enhancing performance and addressing
                industry challenges.</span>
        </div> -->
    </div>

    <!--================FOOTER =================-->
    <?php include_once ('footer.php') ?>

    <!--================FOOTER END =================-->
    <?php include_once ('bottomlink.php') ?>
</body>

</html>