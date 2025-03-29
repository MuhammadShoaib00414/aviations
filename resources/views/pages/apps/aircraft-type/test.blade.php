<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Hierarchy</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f4f4f4;
        }
        .hierarchy {
            text-align: center;
        }
        .card {
            background: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            margin: 10px auto;
            width: 250px;
            position: relative;
        }
        .subordinates {
            display: none;
            margin-left: 40px;
        }
        .toggle-btn {
            cursor: pointer;
            color: blue;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="hierarchy">
        <div class="card">
            <h3>CEO</h3>
            <p class="toggle-btn">Show Subordinates</p>
            <div class="subordinates">
                <div class="card">
                    <h4>Manager 1</h4>
                    <p class="toggle-btn">Show Subordinates</p>
                    <div class="subordinates">
                        <div class="card">
                            <h5>Employee 1</h5>
                        </div>
                        <div class="card">
                            <h5>Employee 2</h5>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <h4>Manager 2</h4>
                    <p class="toggle-btn">Show Subordinates</p>
                    <div class="subordinates">
                        <div class="card">
                            <h5>Employee 3</h5>
                            <p class="toggle-btn">Show Subordinates</p>
                            <div class="subordinates">
                                <div class="card">
                                    <h5>Employee 3</h5>
                                    <p class="toggle-btn">Show Subordinates</p>
                                </div>
                                <div class="card">
                                    <h5>Employee 4</h5>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <h5>Employee 4</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            $('.toggle-btn').click(function() {
                $(this).next('.subordinates').slideToggle();
                $(this).text($(this).text() === 'Show Subordinates' ? 'Hide Subordinates' : 'Show Subordinates');
            });
        });
    </script>
</body>
</html>
