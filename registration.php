<?php include('config.php'); ?>
<?php include('helpers/hepler.php'); ?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
</head>

<body>

    <div class="header">
        <?php include('header.php'); ?>
    </div>

    <section>
        <?php
        $data = [];
        $error = [];

        if (isset($_POST['submit'])) {
            $name = validate($_POST['name']);
            if (!empty($name)) {
                if (preg_match("/^[a-zA-Z ]*$/", $name)) {
                    $data['name'] = $name;
                } else {
                    $error['name'] = "Invalid name";
                }
            } else {
                $error['name'] = "Name is required";
            }

            $email = validate($_POST['email']);
            if (!empty($email)) {
                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $data['email'] = $email;
                } else {
                    $error['email'] = "Invalid email";
                }
            } else {
                $error['email'] = "Email is required";
            }
        }
        // print_r($data);

        if (empty($error)) {
            try {
                $sql = "INSERT INTO users(name, email) VALUES(:name, :email)";
                $stmt = $conn->prepare($sql);
                $stmt->bindParam(':name', $data['name']);
                $stmt->bindParam(':email', $data['email']);
                $stmt->execute();
            } catch (PDOException $e) {
                // $error['db_error'] = "Database error: " . $e->getMessage();
            }
        }

        ?>
        <div class="container mt-5 pt-5">
            <div class="row">
                <div class="col-md-5">
                    <div class="img">
                        <img src="" alt="">
                    </div>
                </div>
                <div class="col-md-7">
                    <span class="text-danger"><?php echo $error['db_error'] ?? ''; ?></span>
                    <form action="" method="post">
                        <div class="mb-3">
                            <label for="name" class="form-label">Enter your name</label>
                            <input type="text" name="name" class="form-control" id="name" aria-describedby="emailHelp">
                            <span class="text-danger"><?php echo $error['name'] ?? ''; ?></span>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Enter your email</label>
                            <input type="email" name="email" class="form-control" id="email" aria-describedby="emailHelp">
                            <span class="text-danger"><?php echo $error['email'] ?? ''; ?></span>
                        </div>
                        <!-- <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" id="password">
                            <span class="text-danger"><?php echo $error['password'] ?? ''; ?></span>
                        </div> -->
                        <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
</body>

</html>