<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="keywords"
        content="">
    <meta name="description" content="chirp">

    <title>Chirp Guide</title>

    <!-- App favicon -->
    <link rel="shortcut icon" href="assets/img/icon-logo.png">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Raleway:wght@600;700&display=swap" rel="stylesheet">


    <!-- Icon CSS -->
    <link href="assets/css/vendor/materialdesignicons.min.css" rel="stylesheet">
    <link href="assets/css/vendor/remixicon.css" rel="stylesheet">

    <!-- Vendor -->
    <link href="assets/css/vendor/prism.css" rel="stylesheet">

    <!-- Tailwindcss -->
    <script src="assets/js/vendor/tailwindcss3.4.0.js"></script>

    <!-- Main CSS -->
    <link id="mainCss" href="assets/css/style.css" rel="stylesheet">

    <link id="docCss" href="assets/css/doc.css" rel="stylesheet">
</head>

<body>
    <main class="wrapper sb-default min-h-screen flex flex-col items-stretch">

        <!--Header -->
        <header class="gx-header h-[100px] px-[12px] fixed top-0 w-full right-0 flex items-center justify-center lg:z-[15] z-[20]">
            <div class="w-full px-[12px]">
                <div class="gx-header-items flex flex-row justify-between items-center">
                    <div class="left-header h-[70px] flex flex-row items-center">
                        <a href="javascript:void(0)" class="gx-toggle-sidebar flex items-center">
                            <a href="../." class="gx-toggle-sidebar">
                                <img src="assets/img/logo.png" alt="full-logo" class="white-mode-logo w-[100px]">
                                <img src="assets/img/logo.png" alt="full-logo" class="dark-mode-logo w-[100px]">
                            </a>
                        </a>
                        <div class="header-search-box ml-[70px] relative">
                            <div class="header-search-drop">
                                <a href="javascript:void(0)" class="open-search lg:hidden block w-[30px] h-[30px] text-[#9799a7] flex items-center justify-center lg:text-[21px] text-[18px]"><i class="ri-search-line"></i></a>
                                <form class="gx-search bg-transparent relative z-[20]">
                                    <input class="search-input min-w-[300px] h-[40px] px-[15px] rounded-[5px] bg-[#fff] border-[1px] border-solid border-[#eee]" type="text" placeholder="Search...">
                                    <a href="javascript:void(0)" class="search-btn w-[30px] h-[30px] absolute top-[50%] lg:right-[5px] right-[18px] flex items-center justify-center"><i class="ri-search-line text-[#9799a7]"></i>
                                    </a>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="right-header flex flex-row">

                        <a href="javascript:void(0)" class="btn-topic mr-[5px] w-[35px] h-[35px] border-[1px] border-solid border-[#eee] rounded-[5px] items-center justify-center new-menu"><i class="ri-menu-2-line text-[#9799a7] text-[20px]"></i></a>
                        <a href="#" class="gx-btn-primary contact-btn">Contact Now</a>
                    </div>
                </div>
            </div>
        </header>