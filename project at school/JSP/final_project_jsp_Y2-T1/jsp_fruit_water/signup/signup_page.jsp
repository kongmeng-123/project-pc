<%@ page import="java.sql.*" %>
<!doctype html>
<html lang="en">
	<head>
		<meta charset="UTF-8" />
		<meta content="width=device-width,initial-scale=1" name="viewport" />
		<title>Fresh Beverage - Special Product Page</title>
		<link href="http://sfonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="styles.css">
		  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	</head>
	<body>
		<div class="banner">
			<p>Everything you want to drink, buy now</p>
		</div>
		<header class="header">
			<div class="header-left">
				<img alt="Logo" src="../image/Logo drink.png" class="logo" />
				<nav class="nav">
					<a href="#">Home</a>
					<a href="#">About us</a>
					<a href="#">Contract</a>
				</nav>
			</div>
			<div class="phone">
				<span><i class="fa-solid fa-phone"></i></span>
				<span>+856 20 78928459</span>
			</div>
		</header>
		<main class="container">
			<div class="content-grid">
				<div class="login-form">
					<h2>Sign up</h2>
					<form method="post" >
						<div class="form-group">
							<input type="text" name="user_name" placeholder="Name" required />
						</div>
						<div class="form-group">
							<input type="email" name="user_email" placeholder="Email" required />
						</div>
						<div class="form-group">
							<input type="text" name="user_gender" placeholder="Gender" />
						</div>
						<div class="form-group">
							<input type="password" name="user_password" placeholder="Password" required id="password" />
						</div>
						<div class="checkbox-group">
							<input type="checkbox" id="showPassword" />
							<label for="showPassword">see password</label>
						</div>
						<div class="button-group">
							<button class="btn btn-outline" type="submit">Sign up</button>
						</div>
						<p style="font-weight: 500; font-size: 14px">
							If you have account,
							<a href="../login/index.jsp" style="color: #4ade80">
								<b>Login</b>
							</a>
						</p>
					</form>
				</div>
				<div class="product-showcase">
					<div class="hero-image">
						<img alt="Fresh drinks" src="../image/many cups2.jpg" />
					</div>
					<div class="products-grid">
						<div class="product-card">
							<img alt="Strawberry Smoothie" src="../image/cup1.jpg" />
							<div class="product-info">
								<p>15.000 kip</p>
								<button class="btn btn-primary">buy</button>
							</div>
						</div>
						<div class="product-card">
							<img alt="Mojito" src="../image/cup2.jpg" />
							<div class="product-info">
								<p>15.000 kip</p>
								<button class="btn btn-primary">buy</button>
							</div>
						</div>
						<div class="product-card">
							<img alt="Blue Lagoon" src="../image/cup3.jpg" />
							<div class="product-info">
								<p>15.000 kip</p>
								<button class="btn btn-primary">buy</button>
							</div>
						</div>
					</div>
				</div>
			</div>
		</main>
		<script>
			document.getElementById("showPassword").addEventListener("change", function () {
				const password = document.getElementById("password");
				password.type = this.checked ? "text" : "password";
			});
		</script>


<%
String user_name     = request.getParameter("user_name");
String user_email    = request.getParameter("user_email");
String user_gender   = request.getParameter("user_gender");
String user_password = request.getParameter("user_password");

if(user_email != null){

    String url  = "jdbc:mysql://localhost:3306/fruit_water?useSSL=false&serverTimezone=UTC";
    String user = "root";
    String pass = "Kuv#1234";

    Connection conn = null;
    PreparedStatement checkStmt = null;
    PreparedStatement insertStmt = null;
    ResultSet rs = null;

    try{
        Class.forName("com.mysql.cj.jdbc.Driver");
        conn = DriverManager.getConnection(url, user, pass);

        // 🔍 CHECK EMAIL
        String checkSql = "SELECT user_email FROM user_tb WHERE user_email = ?";
        checkStmt = conn.prepareStatement(checkSql);
        checkStmt.setString(1, user_email);
        rs = checkStmt.executeQuery();

        if(rs.next()){
%>
            <script>
                alert("that user already sign up");
            </script>
<%
        } else {
            // ➕ INSERT USER
            String insertSql =
                "INSERT INTO user_tb (user_name, user_email, user_gender, user_password) " +
                "VALUES (?, ?, ?, ?)";

            insertStmt = conn.prepareStatement(insertSql);
            insertStmt.setString(1, user_name);
            insertStmt.setString(2, user_email);
            insertStmt.setString(3, user_gender);
            insertStmt.setString(4, user_password);
            insertStmt.executeUpdate();
%>
            <script>
                alert("Sign up successful!");
            </script>
<%
        }

    } catch(Exception e){
        out.println("Error: " + e.getMessage());
    } finally {
        try{ if(rs != null) rs.close(); }catch(Exception e){}
        try{ if(checkStmt != null) checkStmt.close(); }catch(Exception e){}
        try{ if(insertStmt != null) insertStmt.close(); }catch(Exception e){}
        try{ if(conn != null) conn.close(); }catch(Exception e){}
    }
}
%>
	</body>
</html>
