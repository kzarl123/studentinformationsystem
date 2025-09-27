<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In</title>
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css"> 
</head>
<body>
    <?php include 'navbar.php'; ?>
       <div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="row w-100 justify-content-center">
            <div class="col-md-6">
                <form action="home.html" method="post"> 
                    <div class="form-group mb-2">
                        <label for="">User Name</label>
                        <input type="username" class="form-control" placeholder="Username" required>
                    </div>
                    <div class="form-group mb-2">                
                        <label for="">Password</label>
                        <input type="password" class="form-control" placeholder="Password" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                    <a class="btn btn-default" href="Index.html">Cancel</a>            
                </form>
            </div>
        </div>
    </div>
</body>
</html>