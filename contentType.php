<?php
    if($_GET){
    require 'header.php'; 
    $type_id = $_GET['id'];
    
    $sql_type = "SELECT * FROM content_type WHERE type_id = $type_id";
    $rs_type = $obj->query($sql_type);
    $row_type = $rs_type->fetch(PDO::FETCH_ASSOC);
    
?>
    <!-- breadcrumb start-->
    <section class="breadcrumb breadcrumb_bg">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb_iner text-center">
                        <div class="breadcrumb_iner_item">
                            <h2><?php echo $row_type['type_name'] ?></h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- breadcrumb start-->

    <!--::chefs_part start::-->
    <!-- food_menu start-->
    <section class="food_menu gray_bg">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-lg-12">
                    <div class="section_tittle">
                        <h2>ລາຍການຄູ່ມືອາຫານ</h2>
                    </div>
                </div>
                
                <div class="col-lg-12">
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active single-member" id="Special" role="tabpanel"
                            aria-labelledby="Special-tab">
                            <div class="row">
                                <?php 
                                    $sql = "SELECT * FROM content WHERE type_id = $type_id";
                                    $rs = $obj->query($sql);
                                    while($row = $rs->fetch(PDO::FETCH_ASSOC)){
                                ?>
                                <div class="col-sm-6 col-lg-6">
                                    <div class="single_food_item media">
                                        <img src="admin/uploads_cover/<?php echo $row['cover_image'] ?>" class="mr-3" alt="..." width="40%">
                                        <div class="media-body align-self-center">
                                            <h3><?php echo $row['content_name'] ?></h3>
                                            <p><?php echo $row_type['type_name'] ?></p>
                                            <a href="readMore.php?id=<?php echo $row['content_id'] ?>">
                                                <h5>ອ່ານເພິ່ມເຕີມ</h5>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <?php } ?>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- food_menu part end-->
    <!--::chefs_part end::-->

   
<?php require 'footer.php' ?>
<?php }else{
    header('location:index.php');
}
?>