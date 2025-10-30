<?php include('config.php'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New Blog</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <!-- include summernote css -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="header">
        <?php include('header.php'); ?>
    </div>
    <?php 

    $data = [];
    $error = [];

    if (isset($_POST['submit'])) {
        $title = $_POST['title'];
        if (!empty($title)) {
            $data['title'] = $title;
        } else {
            $error['title'] = "Title is required";
        }
    }

    if (isset($_POST['submit'])) {
        $description = $_POST['description'];
        if (!empty($description)) {
            $data['description'] = $description;
        } else {
            $error['description'] = "Content is required";
        }
    }

    if (empty($error)) {
        // print_r($data);
        try {
            $sql = "INSERT INTO blogs (title, description) VALUES (:title, :description)";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':title', $data['title']);
            $stmt->bindParam(':description', $data['description']);
            $stmt->execute();
            echo "New blog created successfully";
            header('Location: blog.php');
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }
    ?>

    <div class="container my-5">
        <div class="card shadow-lg p-4 rounded-4">
            <h2 class="text-center mb-4 text-primary">📝 Create New Blog</h2>
            <form action="#" method="POST" enctype="multipart/form-data">

                <!-- Blog Title -->
                <div class="mb-3">
                    <label class="form-label fs-2 fw-bold">Blog Title</label>
                    <input type="text" name="title" class="form-control py-3" placeholder="Enter blog title" required>
                    <span class="text-danger"><?php echo $error['title'] ?? ''; ?></span>
                </div>

                <!-- Blog Image -->
                <div class="mb-3">
                    <label class="form-label fs-2">Blog Image</label>
                    <input type="file" name="image" class="form-control py-3" >
                </div>

                <!-- Content -->
                <div class="mb-3">
                    <label class="form-label fs-2">Blog Content</label>
                    <textarea name="description" id="content" class=" rounded-4" rows="10" placeholder="Write your full blog here..." required></textarea>
                    <span class="text-danger"><?php echo $error['description'] ?? ''; ?></span>
                </div>

                <!-- Submit -->
                <div class="d-flex justify-content-center  mt-4 gap-4">
                    <!-- draft button -->
                    <button type="submit" name="draft" id="submit" class="btn btn-secondary px-5 py-2">Save as Draft</button>
                    <button type="submit" name="submit" id="submit" class="btn btn-primary px-5 py-2">Publish Blog</button>
                </div>

            </form>
        </div>
    </div>

    <!-- jquery js -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
    <!-- include summernote js -->
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.js"></script>
    <!--  -->
    <script>
        $(document).ready(function() {
            $('#content').summernote({
                height: 300,
                placeholder: 'Write your full blog here...'
            });
        });
    </script>
</body>

</html>