<main class="mb-4">
    <div class="container px-4 px-lg-5">
        <div class="row gx-4 gx-lg-5 justify-content-center">
            <div class="col-md-10 col-lg-8 col-xl-7">
                <h1>Login</h1>
                <div class="my-5">

                    <form method="POST" action="index.php?page=auth-login">

                        <div class="form-floating">
                            <input class="form-control" id="email" name="email" type="email"
                                placeholder="Enter your email..." />
                            <label for="email">Email address</label>


                            <div class="form-floating">
                                <input class="form-control" id="phone" name="password" type="password" />
                                <label for="phone">password</label>
                            </div>
                        </div>

                </div>
                <button class="btn btn-primary text-center mt-4" id="submitButton" type="submit">Login</button>
                </form>
            </div>
        </div>
    </div>
    </div>
</main>