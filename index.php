<?php include('config.php'); ?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="./css/index.css">
</head>

<body>
    <div class="header">
        <?php include('header.php'); ?>
    </div>



    <div class="container mt-5 student-cards">
        <div class="row g-5">
            <?php
            $sql = "SELECT * FROM users";
            $result = $conn->query($sql);

            if ($result->rowCount() > 0) {
                foreach ($result as $row) { ?>
                    <div class="col-md-3">
                        <div class="student-card">
                            <div class="left">
                                <div class="vertical-text">STUDENT</div>
                            </div>

                            <div class="right">
                                <img class="image" src="<?php echo $row['image']??''; ?>" alt="student photo" />
                                <div class="name"><?php echo $row['name']??''; ?></div>
                                <div class="batch">Batch: 2025 - Section A</div>
                            </div>
                        </div>
                    </div>
            <?php }
            }

            ?>
        </div>
    </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>