<?php
include "db.php";
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $name = $_POST["name"];
    $email = $_POST["email"];
    $pass =password_hash($_POST["pass"],PASSWORD_DEFAULT);
    $mobile = $_POST["mobile"];
    $city = $_POST["city"];
    $address = $_POST["address"];
    $food = $_POST["food"];
    $birth = $_POST["birth"];

    $sql = $Conn->prepare("insert into users(name,email,password,Mobile,birth,food,City,Address) values(?,?,?,?,?,?,?,?)");
    $sql->bind_param("sssissss",$name,$email,$pass,$mobile,$birth,$food,$city,$address);
    if($sql->execute()){
        header("location:login.php");

    }
}
?>

<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <!-- place navbar here -->
        </header>
        <main>
            <h1 class="my-2 text-center">Registration Page</h1>
            <form action="" method="post">
                <div
                    class="container col-5 my-3 shadow"
                >
                    <div class="mb-3">
                        <label for="" class="form-label">Name</label>
                        <input
                            type="text"
                            class="form-control"
                            name="name"
                            id="name"
                            aria-describedby="helpId"
                            placeholder=""
                        />
                        
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Email</label>
                        <input
                            type="email"
                            class="form-control"
                            name="email"
                            id="email"
                            aria-describedby="emailHelpId"
                            placeholder="abc@mail.com"
                        />
                        
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Password</label>
                        <input
                            type="password"
                            class="form-control"
                            name="pass"
                            id=""
                            placeholder=""
                        />
                    </div>
                    
                    <div class="mb-3">
                        <label for="" class="form-label">Mobile Number</label>
                        <input
                            type="number"
                            class="form-control"
                            name="mobile"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                        
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Birth</label>
                        <input
                            type="text"
                            class="form-control"
                            name="birth"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                        
                    </div>
                    

                    <div class="mb-3">
                        <label for="" class="form-label">Food Perferences</label>
                        <select
                            class="form-select form-select-lg"
                            name="food"
                            id=""
                        >
                            <option selected>Select one</option>
                            <option value="Vegetarian">Vegetarian</option>
                            <option value="Non-Vegetarian">Non-Vegetarian</option>
                            
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="" class="form-label">City</label>
                        <select
                            class="form-select form-select-lg"
                            name="city"
                            id=""
                        >
                            <option selected>Select one</option>
                            <option value="Mumbai">Mumbai</option>
                            <option value="Pune">Pune</option>
                            <option value="Nashik">Nashik</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Address</label>
                        <input
                            type="text"
                            class="form-control"
                            name="address"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                        
                    </div>
                    
                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Submit
                    </button>
                    
                    
                    
                    
                </div>
                
            </form>
        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
