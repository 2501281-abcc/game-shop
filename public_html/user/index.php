<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GAME SHOP</title>
    <link rel="stylesheet" href="../css/user.css">
</head>
<body>

<header class="header">
    <div class="header-top">
        <div class="logo">
            🎮 GAME SHOP
        </div>

        <div class="header-icons">
            <a href="cart.php" class="cart-icon">🛒</a>
            <a href="mypage.php" class="user-icon">👤</a>
        </div>
    </div>

    <nav class="navigation">
        <a href="index.php">ホーム</a>
        <a href="category.php">商品一覧</a>
        <a href="category.php?category=game">ゲーム</a>
        <a href="category.php?category=equipment">周辺機器</a>
        <a href="#">その他</a>
    </nav>
</header>

<main>

    <!-- メインバナー -->
    <section class="main-banner">
        <div class="banner-text">
            <h2>GAME SHOP</h2>
            <p>好きなゲームを探そう</p>
        </div>
    </section>

    <!-- 商品検索 -->
    <section class="search-area">
        <form action="category.php" method="get">
            <input type="text" name="keyword" placeholder="🔍 商品検索">
            <button type="submit">検索</button>
        </form>
    </section>

    <!-- カテゴリー -->
    <section class="category-area">

        <a href="category.php?category=game" class="category-card">
            <div class="category-icon">🎮</div>
            <p>ゲームソフト</p>
        </a>

        <a href="category.php?category=controller" class="category-card">
            <div class="category-icon">🕹️</div>
            <p>コントローラー</p>
        </a>

        <a href="category.php?category=headphone" class="category-card">
            <div class="category-icon">🎧</div>
            <p>ヘッドホン</p>
        </a>

        <a href="category.php?category=keyboard" class="category-card">
            <div class="category-icon">⌨️</div>
            <p>キーボード</p>
        </a>

    </section>

    <!-- タイムセール -->
    <section class="product-section">

        <h2 class="section-title">🕒 タイムセール</h2>

        <div class="product-list">

            <div class="product-card">
                <img src="../images/items/headphone.jpg" alt="ゲーミングヘッドホン">

                <p class="product-name">ゲーミング<br>ヘッドホン</p>

                <p class="discount">30% Off</p>
                <p class="old-price">￥6,000</p>
                <p class="price">￥4,200</p>

                <button class="cart-button" onclick="addCart()">
                    +カート追加
                </button>

                <button class="favorite-button" onclick="toggleFavorite(this)">
                    +お気に入り
                </button>
            </div>

            <div class="product-card">
                <img src="../images/items/mouse.jpg" alt="ゲーミングマウス">

                <p class="product-name">ゲーミング<br>マウス</p>

                <p class="discount">20% Off</p>
                <p class="old-price">￥7,500</p>
                <p class="price">￥5,000</p>

                <button class="cart-button" onclick="addCart()">
                    +カート追加
                </button>

                <button class="favorite-button" onclick="toggleFavorite(this)">
                    +お気に入り
                </button>
            </div>

            <div class="product-card">
                <img src="../images/items/keyboard.jpg" alt="ゲーミングキーボード">

                <p class="product-name">ゲーミング<br>キーボード</p>

                <p class="discount">30% Off</p>
                <p class="old-price">￥6,500</p>
                <p class="price">￥4,550</p>

                <button class="cart-button" onclick="addCart()">
                    +カート追加
                </button>

                <button class="favorite-button" onclick="toggleFavorite(this)">
                    +お気に入り
                </button>
            </div>

            <div class="product-card">
                <img src="../images/items/controller.jpg" alt="ゲーミングコントローラー">

                <p class="product-name">ゲーミング<br>コントローラー</p>

                <p class="discount">20% Off</p>
                <p class="old-price">￥8,000</p>
                <p class="price">￥6,400</p>

                <button class="cart-button" onclick="addCart()">
                    +カート追加
                </button>

                <button class="favorite-button" onclick="toggleFavorite(this)">
                    +お気に入り
                </button>
            </div>

        </div>

    </section>

    <!-- 人気ランキング -->
    <section class="product-section">

        <h2 class="section-title">⭐ 人気ランキング</h2>

        <div class="ranking-list">

            <div class="product-card">
                <div class="rank">🥇</div>

                <img src="../images/items/headphone.jpg" alt="ゲーミングヘッドホン">

                <p class="product-name">ゲーミング<br>ヘッドホン</p>

                <p class="price">￥9,900</p>

                <p class="rating">★★★★★</p>

                <button class="cart-button" onclick="addCart()">
                    +カート追加
                </button>

                <button class="favorite-button" onclick="toggleFavorite(this)">
                    +お気に入り
                </button>
            </div>

            <div class="product-card">
                <div class="rank">🥈</div>

                <img src="../images/items/mouse.jpg" alt="ゲーミングマウス">

                <p class="product-name">ゲーミング<br>マウス</p>

                <p class="price">￥8,800</p>

                <p class="rating">★★★★★</p>

                <button class="cart-button" onclick="addCart()">
                    +カート追加
                </button>

                <button class="favorite-button" onclick="toggleFavorite(this)">
                    +お気に入り
                </button>
            </div>

            <div class="product-card">
                <div class="rank">🥉</div>

                <img src="../images/items/keyboard.jpg" alt="ゲーミングキーボード">

                <p class="product-name">ゲーミング<br>キーボード</p>

                <p class="price">￥9,190</p>

                <p class="rating">★★★★★</p>

                <button class="cart-button" onclick="addCart()">
                    +カート追加
                </button>

                <button class="favorite-button" onclick="toggleFavorite(this)">
                    +お気に入り
                </button>
            </div>

        </div>

    </section>

</main>

<footer class="footer">
    <p>&copy; GAME SHOP</p>
</footer>

<script>

    // カート追加
    function addCart() {
        alert("カートに追加しました。");
    }

    // お気に入り登録
    function toggleFavorite(button) {

        if (button.classList.contains("active")) {
            button.classList.remove("active");
            button.textContent = "+お気に入り";
        } else {
            button.classList.add("active");
            button.textContent = "★お気に入り";
        }

    }

</script>

</body>
</html>
