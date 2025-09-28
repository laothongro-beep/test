<?php 
    if($_GET){
    require 'config.php';
    $conId = $_GET['id'];
    $sql = "SELECT * FROM content WHERE content_id = $conId";
    $rs = $obj->query($sql);
    $row = $rs->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Open PDF Reader</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      padding: 20px;
    }

    #pdfViewer {
      width: 100%;
      height: 600px;
      border: 1px solid #ccc;
      margin-top: 20px;
    }

    .btn-back {
      padding: 10px 20px;
      background-color: #007BFF;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      margin-bottom: 20px;
    }

    .btn-back:hover {
      background-color: #0056b3;
    }
  </style>
</head>
<body>

  <button class="btn-back" onclick="history.back()">ກັບຄືນ</button>

  <h1>ອ່ານຄູ່ມືການເຮັດອາຫານ</h1>

  <div id="pdfViewerContainer">
    <embed id="pdfViewer" type="application/pdf" src="admin/uploads/<?php echo $row['content']?>">
  </div>

</body>
</html>
<?php }else{
    header('location:index.php');
} ?>