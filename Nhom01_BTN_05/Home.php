            color: #245b91;
        }

        .button.secondary:hover {
            background: #dce8f4;
        }

        .note {
            margin-top: 24px;
            padding: 15px 18px;
            border-left: 4px solid #4f8cbd;
            border-radius: 8px;
            background: #eaf2f9;
            color: #4d6076;
            font-size: 13px;
        }

        footer {
            margin-top: 48px;
            padding: 20px 10px;
            border-top: 1px solid #e2e9f1;
            color: #7b8999;
            text-align: center;
            font-size: 12px;
        }

        @media (max-width: 650px) {
            .topbar {
                padding: 14px 18px;
            }

            .topbar-inner {
                align-items: flex-start;
                flex-direction: column;
            }

            .nav-links {
                width: 100%;
                flex-wrap: wrap;
            }

            .page {
                margin: 28px auto;
            }

            .hero {
                padding: 30px 23px;
            }

            .actions {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <a class="brand" href="Home.php">
                <span class="brand-icon" aria-hidden="true">📚</span>
                <span>Quản lý sách</span>
            </a>

            <nav class="nav-links" aria-label="Điều hướng chính">
                <a href="Home.php">Trang chủ</a>
                <a href="add.php">Thêm sách</a>
                <a href="List.php">Danh sách sách</a>
            </nav>
        </div>
    </header>

    <main class="page">
        <section class="hero">
            <span class="eyebrow">BÀI TẬP NHÓM 05 · PHP &amp; MYSQL</span>
            <h1>Hệ thống quản lý sách</h1>
            <p>
                Chào mừng bạn đến với hệ thống quản lý sách. Bạn có thể thêm sách mới
                và xem danh sách sách đã được lưu trong cơ sở dữ liệu.
            </p>
        </section>

        <section aria-labelledby="actions-title">
            <div class="section-heading">
                <h2 id="actions-title">Chức năng chính</h2>
                <p>Chọn chức năng bạn muốn thực hiện.</p>
            </div>

            <div class="actions">
                <article class="action-card">
                    <div class="action-icon" aria-hidden="true">＋</div>
                    <h3>Thêm sách mới</h3>
                    <p>
                        Nhập thông tin sách vào biểu mẫu và lưu dữ liệu vào cơ sở dữ liệu.
                    </p>
                    <a class="button" href="add.php">Mở biểu mẫu thêm sách</a>
                </article>

                <article class="action-card">
                    <div class="action-icon" aria-hidden="true">▤</div>
                    <h3>Danh sách sách</h3>
                    <p>
                        Xem các sách đã được lưu và kiểm tra thông tin trong hệ thống.
                    </p>
                    <a class="button secondary" href="List.php">Xem danh sách sách</a>
                </article>
            </div>
        </section>

        <div class="note">
            <strong>Lưu ý:</strong> Các chức năng thêm và xem sách sẽ hoạt động khi
            những tệp <code>add.php</code>, <code>List.php</code> và kết nối cơ sở dữ liệu
            <code>DB.php</code> được hoàn thiện.
        </div>

        <footer>
            Bài tập nhóm 05 · Lập trình ứng dụng Web · Hệ thống quản lý sách
        </footer>
    </main>
</body>
</html>
