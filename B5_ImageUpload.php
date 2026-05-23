<!-- image_upload.php -->

<?php

if(isset($_POST['upload']))
{
    $file = $_FILES['image'];

    $filename = $file['name'];
    $filesize = $file['size'];
    $tmpname = $file['tmp_name'];

    $allowed = array("jpg", "jpeg", "png");

    $fileExt = strtolower(pathinfo($filename,
    PATHINFO_EXTENSION));

    // Validate extension
    if(in_array($fileExt, $allowed))
    {
        // File size validation (2MB)
        if($filesize < 2000000)
        {
            move_uploaded_file($tmpname,
            "uploads/" . $filename);

            echo "Image Uploaded Successfully";
        }
        else
        {
            echo "File Size Too Large";
        }
    }
    else
    {
        echo "Only JPG, JPEG, PNG files allowed";
    }
}

?>

<form method="post"
enctype="multipart/form-data">

Select Image:
<input type="file" name="image"><br><br>

<input type="submit" name="upload"
value="Upload">

</form>