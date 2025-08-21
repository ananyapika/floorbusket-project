<!-- Page Title -->
<section class="page-title">
    <div class="bg-layer" style="background-image: url(<?php echo $breadcrumb_bg; ?>);"></div>
    <div class="auto-container">
        <div class="content-box">
            <h1>
                <?php 
                    echo isset($page_heading[$lastUriSegment]['page_heading']) 
                        ? $page_heading[$lastUriSegment]['page_heading'] 
                        : "Page Not Found";
                ?>
            </h1>
            <ul class="bread-crumb clearfix">
                <?php
                    if (isset($bread_cumbs[$lastUriSegment])) {
                        $breadcrumbs = $bread_cumbs[$lastUriSegment];
                        foreach ($breadcrumbs as $key => $value) {
                            if (!empty($key)) {
                                echo "<li><a href='{$key}'>{$value}</a></li>";
                            } else {
                                echo "<li>{$value}</li>";
                            }
                        }
                    } else {
                        echo "<li><a href='{$base_url}'>Home</a></li>";
                        echo "<li>404</li>";
                    }
                ?>
            </ul>
        </div>
    </div>
</section>
<!-- End Page Title -->


