<?php
include "db.php";

if(isset($_GET["id"])){
    $id = $_GET["id"];

    $sql = $Conn->prepare("select dish_name,category,food_type,price,available_date,description from menu  where id =?");
    $sql->bind_param("i",$id);
    $sql->execute();
    $menu = $sql->get_result()->fetch_assoc();
    
}

if($_SERVER["REQUEST_METHOD"]==="POST"){
    $name =$_POST["name"];
    $cat = $_POST["cat"];
    $food = $_POST["food"];
    $price = $_POST["price"];
    $date = $_POST["date"];
    $desc = $_POST["description"];


    $sql = $Conn->prepare(" update menu set dish_name=? ,category=?,food_type=?,price=?,available_date=?,description=? where id =?");
    $sql->bind_param("sssdssi",$name,$cat,$food,$price,$date,$desc,$id);
    if($sql->execute()){
        header("location:dashboard.php");
        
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
            <nav
                class="navbar navbar-expand-sm navbar-light bg-light"
            >
                <div class="container">
                    <a class="navbar-brand" href="dashboard.php">Restaurant Menu Management</a>
                    <button
                        class="navbar-toggler d-lg-none"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapsibleNavId"
                        aria-controls="collapsibleNavId"
                        aria-expanded="false"
                        aria-label="Toggle navigation"
                    >
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="collapsibleNavId">
                        <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                            <li class="nav-item">
                                <a class="nav-link active" href="#" aria-current="page"
                                    >Hello
                                    <span class=""><?=$_SESSION["name"] ?></span></a
                                >
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="insert.php">Add Menu</a>
                            </li>
                            
                        </ul>
                        <form class="d-flex my-2 my-lg-0">
                            
                            <a
                                name=""
                                id=""
                                class="btn btn-primary"
                                href="logout.php"
                                role="button"
                                >LogOut</a
                            >
                            
                        </form>
                    </div>
                </div>
            </nav>
            
        </header>
        <main>
            
            <form action="" method="post">
                <div
                    class="container col-4 shadow text-center my-5"
                >   
                    <h1 class ="my-3 text-center">Add Your Menu </h1>
                    <div class="mb-3">
                        <label for="" class="form-label">Dish Name</label>
                        <input
                            type="text"
                            class="form-control"
                            name="name"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value = "<?=$menu["dish_name"]?>"
                        />
                        
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Category</label>
                        <input
                            type="text"
                            class="form-control"
                            name="cat"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value = "<?=$menu["category"]?>"
                        />
                        
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Food Type</label>
                        <input
                            type="text"
                            class="form-control"
                            name="food"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value = "<?=$menu["food_type"]?>"
                        />
                        
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Price</label>
                        <input
                            type="number"
                            class="form-control"
                            name="price"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value = "<?=$menu["price"]?>"
                        />
                        
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Aviilable Date</label>
                        <input
                            type="text"
                            class="form-control"
                            name="date"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value = "<?=$menu["available_date"]?>"
                        />
                       
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Description</label>
                        <input
                            type="text"
                            class="form-control"
                            name="description"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value = "<?=$menu["description"]?>"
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
