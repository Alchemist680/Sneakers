<!DOCTYPE html>
<html lang="ru">

<head>
    <!-- basic -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- mobile metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="viewport" content="initial-scale=1, maximum-scale=1">
    <!-- site metas -->
    <title>Collection - Pullshoes</title>
    <meta name="keywords" content="">
    <meta name="description" content="">
    <meta name="author" content="">
    <!-- bootstrap css -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- style css -->
    <link rel="stylesheet" href="css/style.css">
    <!-- Responsive-->
    <link rel="stylesheet" href="css/responsive.css">
    <!-- fevicon -->
    <link rel="icon" href="images/fevicon.png" type="image/gif" />
    <!-- Scrollbar Custom CSS -->
    <link rel="stylesheet" href="css/jquery.mCustomScrollbar.min.css">
    <!-- Tweaks for older IEs-->
    <link rel="stylesheet" href="https://netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css">
    <!-- owl stylesheets -->
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/2.1.5/jquery.fancybox.min.css" media="screen">
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script><![endif]-->
</head>

<body class="main-layout">
    <?php require_once("db.php"); ?>

    <!-- ============================================
    HEADER
    ============================================ -->
    <div class="header_section">
        <div class="container">
            <div class="row">
                <div class="col-sm-3">
                    <div class="logo">
                        <a href="index.php"><img src="images/logo.png" alt="Pullshoes"></a>
                    </div>
                </div>
                <div class="col-sm-9">
                    <nav class="navbar">
                        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse" id="navbarNav">
                            <ul class="navbar-nav">
                                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                                <li class="nav-item"><a class="nav-link active" href="collection.php">Collection</a></li>
                                <li class="nav-item"><a class="nav-link" href="shoes.php">Shoes</a></li>
                                <li class="nav-item"><a class="nav-link" href="racing-boots.php">Racing Boots</a></li>
                                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                                <li class="nav-item"><a class="nav-link last" href="#"><img src="images/search_icon.png" alt="Search"></a></li>
                                <li class="nav-item"><a class="nav-link last" href="contact.php"><img src="images/shop_icon.png" alt="Cart"></a></li>
                            </ul>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================
    PAGE HEADER
    ============================================ -->
    <div class="page_header">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h1 class="page_title">Collection</h1>
                    <p class="page_subtitle">Explore our latest collection of premium footwear</p>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================
    COLLECTION SECTION
    ============================================ -->
    <div class="layout_padding collection_section">
        <div class="container">
            <div class="section-title">
                <span class="badge">New Arrivals</span>
                <h2>New Collection</h2>
                <p>consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation</p>
            </div>

            <div class="collection_section_2">
                <div class="row">
                    <div class="col-md-6">
                        <div class="about-img">
                            <button class="new_bt">New</button>
                            <div class="shoes-img">
                                <img src="images/shoes-img1.png" alt="Men Sports">
                            </div>
                            <p class="sport_text">Men Sports</p>
                            <div class="dolar_text">$<strong>90</strong></div>
                            <div class="star_icon">
                                <ul>
                                    <li><a href="#"><img src="images/star-icon.png" alt="star"></a></li>
                                    <li><a href="#"><img src="images/star-icon.png" alt="star"></a></li>
                                    <li><a href="#"><img src="images/star-icon.png" alt="star"></a></li>
                                    <li><a href="#"><img src="images/star-icon.png" alt="star"></a></li>
                                    <li><a href="#"><img src="images/star-icon.png" alt="star"></a></li>
                                </ul>
                            </div>
                            <button class="seemore_bt">See More</button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="about-img2">
                            <div class="shoes-img2">
                                <img src="images/shoes-img2.png" alt="Men Sports">
                            </div>
                            <p class="sport_text">Men Sports</p>
                            <div class="dolar_text">$<strong>90</strong></div>
                            <div class="star_icon">
                                <ul>
                                    <li><a href="#"><img src="images/star-icon.png" alt="star"></a></li>
                                    <li><a href="#"><img src="images/star-icon.png" alt="star"></a></li>
                                    <li><a href="#"><img src="images/star-icon.png" alt="star"></a></li>
                                    <li><a href="#"><img src="images/star-icon.png" alt="star"></a></li>
                                    <li><a href="#"><img src="images/star-icon.png" alt="star"></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================
    RACING BOOTS SECTION
    ============================================ -->
    <div class="collectipn_section_3">
        <div class="container">
            <div class="section-title">
                <span class="badge">Special Offer</span>
                <h2>Racing Boots</h2>
                <p>consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation</p>
            </div>

            <div class="racing_shoes">
                <div class="row">
                    <div class="col-md-8">
                        <div class="shoes-img3">
                            <img src="images/shoes-img3.png" alt="Racing Boots">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="sale_text">
                            <strong>Sale <br><span>JOGING</span><br>SHOES</strong>
                        </div>
                        <div class="number_text">
                            <strong>$ <span>100</span></strong>
                        </div>
                        <button class="seemore">See More</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================
    FOOTER
    ============================================ -->
    <div class="section_footer">
        <div class="container">
            <div class="mail_section">
                <div class="row">
                    <div class="col-sm-6 col-lg-2">
                        <div><a href="#"><img src="images/footer-logo.png" alt="Logo"></a></div>
                    </div>
                    <div class="col-sm-6 col-lg-2">
                        <div class="footer-logo">
                            <img src="images/phone-icon.png" alt="Phone">
                            <span class="map_text">(71) 1234567890</span>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="footer-logo">
                            <img src="images/email-icon.png" alt="Email">
                            <span class="map_text">Demo@gmail.com</span>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="social_icon">
                            <ul>
                                <li><a href="#"><img src="images/fb-icon.png" alt="Facebook"></a></li>
                                <li><a href="#"><img src="images/twitter-icon.png" alt="Twitter"></a></li>
                                <li><a href="#"><img src="images/in-icon.png" alt="Instagram"></a></li>
                                <li><a href="#"><img src="images/google-icon.png" alt="Google"></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-sm-2"></div>
                </div>
            </div>

            <div class="footer_section_2">
                <div class="row">
                    <div class="col-sm-4 col-lg-2">
                        <p class="dummy_text">ipsum dolor sit amet, consectetur ipsum dolor sit amet, consectetur ipsum dolor sit amet,</p>
                    </div>
                    <div class="col-sm-4 col-lg-2">
                        <h2 class="shop_text">Address</h2>
                        <div class="image-icon">
                            <img src="images/map-icon.png" alt="Map">
                            <span class="pet_text">No 40 Baria Sreet 15/2 NewYork City, NY, United States.</span>
                        </div>
                    </div>
                    <div class="col-sm-4 col-md-6 col-lg-3">
                        <h2 class="shop_text">Our Company</h2>
                        <div class="delivery_text">
                            <ul>
                                <li>Delivery</li>
                                <li>Legal Notice</li>
                                <li>About us</li>
                                <li>Secure payment</li>
                                <li>Contact us</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <h2 class="adderess_text">Products</h2>
                        <div class="delivery_text">
                            <ul>
                                <li>Prices drop</li>
                                <li>New products</li>
                                <li>Best sales</li>
                                <li>Contact us</li>
                                <li>Sitemap</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-2">
                        <h2 class="adderess_text">Newsletter</h2>
                        <div class="form-group">
                            <input type="email" class="enter_email" placeholder="Enter Your email" name="Email">
                        </div>
                        <button class="subscribr_bt">Subscribe</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="copyright">
        2019 All Rights Reserved. <a href="https://html.design">Free html Templates</a>
    </div>

    <!-- ============================================
    JAVASCRIPT FILES
    ============================================ -->
    <script src="js/jquery.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/jquery-3.0.0.min.js"></script>
    <script src="js/plugin.js"></script>
    <script src="js/jquery.mCustomScrollbar.concat.min.js"></script>
    <script src="js/custom.js"></script>
    <script src="js/owl.carousel.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/2.1.5/jquery.fancybox.min.js"></script>
    <script>
        $(document).ready(function() {
            $(".fancybox").fancybox({
                openEffect: "none",
                closeEffect: "none"
            });

            // Header scroll effect
            $(window).scroll(function() {
                if ($(window).scrollTop() > 50) {
                    $('.header_section').addClass('scrolled');
                } else {
                    $('.header_section').removeClass('scrolled');
                }
            });
        });
    </script>
</body>

</html>