<?php include('config.php'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Blog Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="css/blog.css">
</head>

<body>

    <div class="header">
        <?php include('header.php'); ?>
    </div>




    <div class="container my-5 py-5">
        <div class="row g-5">
            <h2 class="text-center fw-bold mb-5">Our Latest Blog</h2>
            <?php
            $sql = "SELECT * FROM blogs";
            $result = $conn->query($sql);

            if ($result->rowCount() > 0) {
                foreach ($result as $row) {
                    // safe tags only
                    $allowed_tags = '<b><i><u><strong><em><span><p><br>';
                    $title = strip_tags($row['title'], $allowed_tags);
                    $title = substr($title, 0, 60);
                    $title = substr($title, 0, strrpos($title, ' '));
                    $description = strip_tags($row['description'], $allowed_tags);
                    $description = substr($description, 0, 400);
                    $description = substr($description, 0, strrpos($description, ' '));
            ?>
                    <div class="col-md-4">
                        <div class="card blog-card h-100 d-flex flex-column">
                            <img class="card-img-top img-fluid" src="https://images.unsplash.com/photo-1499951360447-b19be8fe80f5?ixlib=rb-4.1.0&auto=format&fit=crop&q=80&w=1170" alt="Blog Image" />

                            <div class="card-body">
                                <h5 class="card-title fs-4 fw-bold mb-4"><?php echo $title; ?>...</h5>
                                <p class="card-text fs-5"><?php echo $description; ?>...</p>
                            </div>

                            <div class="card-footer mt-auto d-flex justify-content-between">
                                <a href="blog-details.php?id=<?php echo $row['id']; ?>" class="btn btn-primary">See more</a>
                                <div class="status-btn">
                                    <a href="delete-blog.php?id=<?php echo $row['id']; ?>" class="btn btn-danger">Delete</a>
                                    <a href="update-blog.php?id=<?php echo $row['id']; ?>" class="btn btn-warning">Update</a>
                                </div>
                            </div>
                        </div>
                    </div>
            <?php }
            } ?>
        </div>

    </div>

    <div class="footer">
        <?php include('footer.php'); ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>