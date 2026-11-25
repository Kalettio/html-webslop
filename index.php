<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DYLAN</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <div id="headersidel">
            <img src="images/Dylan.png">

            <nav class="nav">
                <a href="index.php">Homer</a>
                <a href="#">Products</a>
                <a href="#">About</a>
            </nav>
        </div>

        <input type="text" id="searchbar" placeholder="What are you looking for?">

        <button id="bag">Bag (<span id="bagCount">0</span>)</button>

    </header>

    <div class="splashcont">
        <img src="images/splash01.png" class="active">
        <img src="images/splash02.png">
        <img src="images/splash03.png">
        <img src="images/splash04.png">
    </div>

    <div>
        <p class="titlepos">Welcome to DYLAN</p>
    </div>

    <div>
        <p class="splashimgtext">25% DYLAN Family discount on all furniture*</p>
    </div>

    <script>
        const images = document.querySelectorAll('.splashcont img');
        // finds every img element in the container and lists em

        let currentIndex = 0;
        // just a counter really

        setInterval(() => {
            images[currentIndex].classList.remove('active');
            currentIndex = (currentIndex + 1) % images.length;
            images[currentIndex].classList.add('active');
        }, 8000);
            // cycles thru the images adding the active class deciding which img to show
            // it loops back when the amount of images is final image + 1 
            // (so if you have 3 images itll go 0, 1, 2, 0.. before it reaches 4)
            // it does so every 4000ms
    </script>

    <div class="productBGHeader">
        <h3>Perfect for a MARKUS Mansion</h3>
    </div>

    <div class="productBG">
        <div class="productFlexDisplay">

            <a class="productBox" href="./products/markus.php">
                <img src="images/products/kallaxPegboards.png">
                    <div class="productDescript">
                        <h3>MARKUS</h3>
                        <p>Insert with pegboard, white, 30x30cm</p>
                        <h2>€14,⁹⁹</h2>
                </div>
            </a>

            <a class="productBox" href="./products/markus.php">
                <img src="images/products/kallaxPegboards.png">
                    <div class="productDescript">
                        <h3>MARKUS</h3>
                        <p>Insert with pegboard, white, 30x30cm</p>
                        <h2>€14,⁹⁹</h2>
                </div>
            </a>

        </div>
    </div>



</body>
</html>