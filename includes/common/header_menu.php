



    <div class="page-wrapper">

    <!-- preloader -->
    <!-- <div class="loader-wrap">
        <div class="preloader">
            <div class="preloader-close">x</div>
            <div id="handle-preloader" class="handle-preloader">
                <div class="animation-preloader">
                    <div class="spinner"></div>
                    <div class="txt-loading">
                        <span data-text-preloader="f" class="letters-loading">
                        f
                        </span>
                        <span data-text-preloader="l" class="letters-loading">
                        l
                        </span>
                        <span data-text-preloader="o" class="letters-loading">
                        o
                        </span>
                        <span data-text-preloader="o" class="letters-loading">
                        o
                        </span>
                        <span data-text-preloader="r" class="letters-loading">
                        r
                        </span>
                        <span data-text-preloader="b" class="letters-loading">
                        b
                        </span>
                        <span data-text-preloader="u" class="letters-loading">
                        u
                        </span>
                        <span data-text-preloader="s" class="letters-loading">
                        s
                        </span>
                        <span data-text-preloader="k" class="letters-loading">
                        k
                        </span>
                          <span data-text-preloader="e" class="letters-loading">
                        e
                        </span>
                          <span data-text-preloader="t" class="letters-loading">
                        t
                        </span>
                    </div>
                </div>  
            </div>
        </div>
    </div> -->
    <!-- preloader end --> 

    <header class="main-header header-style-seventeen">
        <div class="header-upper header_upper_seventeen">
            <div class="auto-container">
                <div class="inner-container d-flex align-items-center justify-content-between">
                    <div class="left-column d-flex align-items-center">
                        <div class="logo-box">
                            <div class="logo" style="background-image: url(public/assets/images/shape2/shape_5.png);"><a href="<?php echo $base_url?>"><img src="public/assets/images/main-logo-floorbusket.png" alt=""></a></div>
                        </div>
                    </div>
                    <div class="right-column d-flex align-items-center">
                        <div class="nav-outer">
                            <div class="mobile-nav-toggler"><img src="public/assets/images/icons/icon-bar.png" alt=""></div>
                            <nav class="main-menu navbar-expand-md navbar-light">
                                <div class="collapse navbar-collapse show clearfix" id="navbarSupportedContent">
                                   <ul class="navigation">
    <?php foreach ($menu as $key => $value): ?>
        <?php if (is_array($value)): ?>
            <li class="dropdown">
                <a href="javascript:void(0);"><?php echo $key; ?></a>
                <ul>
                    <?php foreach ($value as $subKey => $subValue): ?>
                        <?php if (is_array($subValue)): ?>
                            <li class="dropdown">
                                <a href="javascript:void(0);"><?php echo $subKey; ?></a>
                                <ul>
                                    <?php foreach ($subValue as $childKey => $childValue): ?>
                                        <li><a href="<?php echo $childValue; ?>"><?php echo $childKey; ?></a></li>
                                    <?php endforeach; ?>
                                </ul>
                            </li>
                        <?php else: ?>
                            <li><a href="<?php echo $subValue; ?>"><?php echo $subKey; ?></a></li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            </li>
        <?php else: ?>
            <li><a href="<?php echo $value; ?>"><?php echo $key; ?></a></li>
        <?php endif; ?>
    <?php endforeach; ?>
</ul>

                                </div>
                            </nav>
                        </div>
                        <!-- <button type="button" class="theme-btn search-toggler"><i class="icon-loupe"></i></button> -->
                        <!-- <div class="cart_btn"><a href="shopping-cart.html"><i class="icon-shopping-cart"></i></a></div> -->
                        <div class="header_icon_box d-flex">
                            <i class="icon-calculator"></i>
                            <p><a href="#">Request an <br> Estimate</a></p>
                        </div>
                        <div class="sidemenu-nav-toggler"><img src="public/assets/images/icons/icon-bar4.png" alt=""></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="sticky-header">
            <div class="header-upper header_upper_seventeen">
                <div class="auto-container">
                    <div class="inner-container d-flex align-items-center justify-content-between">
                        <div class="left-column d-flex align-items-center">
                            <div class="logo-box">
                                <div class="logo"><a href="<?php echo $base_url?>"><img src="public/assets/images/main-logo-floorbusket.png" alt=""></a></div>
                            </div>
                        </div>
                        <div class="right-column d-flex align-items-center">
                            <div class="nav-outer">
                                <div class="mobile-nav-toggler"><img src="public/assets/images/icons/icon-bar.png" alt=""></div>
                                <nav class="main-menu navbar-expand-md navbar-light">
                                </nav>
                            </div>
                            <button type="button" class="theme-btn search-toggler"><i class="icon-loupe"></i></button>
                            <div class="cart_btn"><a href="<?php echo $base_url?>"><i class="icon-shopping-cart"></i></a></div>
                            <div class="header_icon_box d-flex">
                                <i class="icon-calculator"></i>
                                <p><a href="#">Request an <br> Estimate</a></p>
                            </div>
                            <div class="sidemenu-nav-toggler"><img src="public/assets/images/icons/icon-bar4.png" alt=""></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mobile-menu">
            <div class="menu-backdrop"></div>
            <div class="close-btn"><span class="fal fa-times"></span></div>
            
            <nav class="menu-box">
                <div class="nav-logo"><a href="index.html"><img src="public/assets/images/main-logo-floorbusket.png" alt="" title=""></a></div>
                <div class="menu-outer"><!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header--></div>
				<!--Social Links-->
				<div class="social-links">
					<ul class="clearfix">
						<li><a href="#"><span class="fab fa-twitter"></span></a></li>
						<li><a href="#"><span class="fab fa-facebook-square"></span></a></li>
						<li><a href="#"><span class="fab fa-pinterest-p"></span></a></li>
						<li><a href="#"><span class="fab fa-instagram"></span></a></li>
						<li><a href="#"><span class="fab fa-youtube"></span></a></li>
					</ul>
                </div>
            </nav>
        </div>

        <div class="nav-overlay">
            <div class="cursor"></div>
            <div class="cursor-follower"></div>
        </div>
    </header> 