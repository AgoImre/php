<html>
    <head>
        <title>Login</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
        <style>
            body {
                display: flex;
                justify-content: center; /* vízszintesen középre */
                align-items: center;     /* függőlegesen középre */
                height: 100vh;           /* teljes képernyő magasság */
                margin: 0;
                background: lightblue;
            }
            #form_container{
                border: 2px solid black;
                border-radius: 15px;
                padding: 20px;
                width: 50%;
                margin: auto;
            }
        </style>
    </head>
    <body>
        
        <div id="form_container">
            <h1>Login</h1>
            <form>
                <div class="form-group row">
                    <label for="inputEmail3" class="col-sm-2 col-form-label">Email</label>
                    <div class="col-sm-10">
                    <input type="email" class="form-control" id="inputEmail3">
                    </div>
                </div>
                </br>
                <div class="form-group row">
                    <label for="inputPassword3" class="col-sm-2 col-form-label">Password</label>
                    <div class="col-sm-10">
                    <input type="password" class="form-control" id="inputPassword3">
                    </div>
                </div>
                </br>
                <div class="form-group row">
                    <div class="col-sm-10">
                    <button type="submit" class="btn btn-primary">Sign in</button>
                    </div>
                </div>
            </form>
        </div>
    </body>
</html>