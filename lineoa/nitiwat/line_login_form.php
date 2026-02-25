<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script charset="utf-8" src="https://static.line-scdn.net/liff/edge/2/sdk.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <title>Line App</title>
</head>

<body>
    <div class="container">
        <div class="row mt-5">
            <div class="col-md">
                <h5 class="text-center">PSU PASSPORT LOGIN</h5>
            </div>
        </div>
        <div class="row">
            <div class="col-md">
                <form method="post" action="authen.php">
                    <div class="mb-3">
                        <label for="txtUsername" class="form-label">Username</label>
                        <input type="text" class="form-control" name="username" value="" id="username" required>
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" value="" id="exampleInputPassword1"
                            required>
                    </div>
                    <input type="hidden" id="LineUserID" name="LineUserID" value="">
                    <div class="d-grid gap-2 mx-auto">
                        <button type="submit" class="btn btn-primary">LOGIN</button>
                    </div>
                </form>
            </div>
        </div>
        <div id="divMessage">

        </div>
    </div>

</body>
<script>
liff.init({
        liffId: '2003358651-xbRXZ96z', // Use own liffId
    })
    .then(() => {
        // start to use LIFF's api
        const accessToken = liff.getAccessToken();
        const idToken = liff.getDecodedIDToken();
        //document.querySelector("#divMessage").innerHTML = idToken.sub;
        document.querySelector("#LineUserID").value = idToken.sub;
        console.log(idToken);
        //alert(accessToken);
    })
    .catch((err) => {
        //console.log(err);
        alert("Error : " + err.message);
    });
</script>

</html>