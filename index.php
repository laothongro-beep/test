<?php require 'header.php' ?>
<?php require 'banner.php' ?>
    <!--::exclusive_item_part start::-->
    <section class="exclusive_item_part blog_item_section">
        <div class="container">
            <div class="row">
                <div class="col-xl-5">
                    <div class="section_tittle">
                        <p>ເມນູຍອດຮິດ</p>
                        <h2>ລາຍການພິເສດຂອງເຮົາ</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <?php
                    $sql = "SELECT * FROM content ORDER BY content_id DESC LIMIT 3";
                    $rs = $obj->query($sql);
                    while($row = $rs->fetch((PDO::FETCH_ASSOC))){
                ?>
                <div class="col-sm-6 col-lg-4">
                    <div class="single_blog_item">
                        <div class="single_blog_img">
                            <img src="admin/uploads_cover/<?php echo $row['cover_image'] ?>" alt="">
                        </div>
                        <div class="single_blog_text">
                            <h3><?php echo $row['content_name'] ?></h3>
                            <p>ເປັນອາຫານທີ່ໄດ້ຮັບຄວາມນິຍົມໃນຊ່ວງນີ້ </p>
                            <a href="readMore.php?id=<?php echo $row['content_id'] ?>" class="btn_3">ອ່ານເພິ່ມເຕີມ <img src="img/icon/left_2.svg" alt=""></a>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </section>
    <!--::exclusive_item_part end::-->

    <!-- about part start-->
    <section class="about_part">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-sm-4 col-lg-5 offset-lg-1">
                    <div class="about_img">
                        <img src="img/about.png" alt="">
                    </div>
                </div>
                <div class="col-sm-8 col-lg-4">
                    <div class="about_text">
                        <h2>ເຮັດອາຫານແຊບ
                            ເທົ່າກັບມັດໃຈທຸກຄົນ.</h2>
                        <h4>ຕອບສະນອງດ້ານການປຸງແຕ່ງອາຫານໄດ້ງ່າຍໆ</h4>
                        <a href="#" class="btn_3">ອ່ານເພິ່ມເຕີມ <img src="img/icon/left_2.svg" alt=""></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- about part end-->

    <!-- intro_video_bg start-->
    <section class="intro_video_bg">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="intro_video_iner text-center">
                        <h2>ສິ່ງທີ່ດີທີ່ສຸດ</h2>
                        <div class="intro_video_icon">
                            <a id="play-video_1" class="video-play-button popup-youtube"
                                href="https://www.youtube.com/watch?v=pBFQdxA-apI">
                                <span class="ti-control-play"></span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- intro_video_bg part start-->

    <!--::exclusive_item_part start::-->
    <section class="blog_item_section blog_section section_padding">
        <div class="container">
            <div class="row">
                <div class="col-xl-5">
                    <div class="section_tittle">
                       <h2>ເມນູອາຫານນະນຳ</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <?php
                    $sql = "SELECT * FROM content ORDER BY content_id ASC LIMIT 3";
                    $rs = $obj->query($sql);
                    while($row = $rs->fetch((PDO::FETCH_ASSOC))){
                ?>
                <div class="col-sm-6 col-lg-4">
                    <div class="single_blog_item">
                        <div class="single_blog_img">
                            <img src="admin/uploads_cover/<?php echo $row['cover_image'] ?>" alt="">
                        </div>
                        <div class="single_blog_text">
                            <div class="date">
                                <a href="#" class="date_item"><?php echo $row['content_name'] ?> </a>
                            </div>
                            <h3><a href="blog.html">ເມນູແນະນຳ</a></h3>
                            <a href="readMore.php?id=<?php echo $row['content_id'] ?>" class="btn_3">ອ່ານເພິ່ມເຕີມ <img src="img/icon/left_1.svg" alt=""></a>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </section>
<?php require 'footer.php' ?>
    <!--::exclusive_item_part end::-->
