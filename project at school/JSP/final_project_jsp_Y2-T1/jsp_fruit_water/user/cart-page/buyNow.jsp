<%@ page import="java.sql.*" %>
<%@ page contentType="text/html;charset=UTF-8" language="java" %>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Processing</title>
    <style>
        .success {
            position: absolute;
            height: 50vh;
            width: 50vw;
            background-color: #4ade80;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%); /* Changed 'translate' to 'transform' for better compatibility */
            text-align: center;
            padding: 50px;
            color: #ffffff;
            border-radius: 10px;
            display: block; /* Changed from none to block so it shows up */
            z-index: 12;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        .success > .title_success {
            font-size: 40px;
        }
        .success .btn_ok {
            background-color: #ffffff;
            height: 50px;
            width: 100px;
            margin-top: 50px; /* Reduced margin to fit better */
            border: none;
            border-radius: 6px;
            font-size: 1.1rem;
            font-weight: 900;
            color: #4ade80;
            cursor: pointer;
        }
        .success .btn_ok:hover {
            box-shadow: inset 0 0 5px rgba(0,0,0,0.5);
            color: #218838;
        }
    </style>
</head>
<body>

<%
    Connection conn = null;
    PreparedStatement psInsert = null;
    PreparedStatement psDelete = null;

    try {
        Class.forName("com.mysql.cj.jdbc.Driver");
        conn = DriverManager.getConnection(
            "jdbc:mysql://localhost:3306/fruit_water?useUnicode=true&characterEncoding=UTF-8",
            "root",
            "Kuv#1234"
        );

        // Start Transaction
        conn.setAutoCommit(false);

        // 1. Insert from order_tb to express_tb
    String insertSql = 
    "INSERT INTO express_tb (Product_ID,user_order) " +
    "SELECT Product_ID, user_order FROM order_tb " +
    "WHERE Product_ID IN (SELECT Product_ID FROM product_tb)";
        psInsert = conn.prepareStatement(insertSql);
        psInsert.executeUpdate();

        // 2. Delete data from order_tb
        String deleteSql = "DELETE FROM order_tb";
        psDelete = conn.prepareStatement(deleteSql);
        psDelete.executeUpdate();

        // 3. Commit
        conn.commit();
%>
    <div class="success">
        <h2 class="title_success">Success</h2>
        <h3>Thank you very much</h3>
        <p>Your order has been processed.</p>
        <a href="../home-page/homepage.jsp">
            <button class="btn_ok">Ok</button>
        </a>
    </div>
<%
    } catch (Exception e) {
        if (conn != null) {
            try { conn.rollback(); } catch (SQLException ignore) {}
        }
        out.println("<div style='color:red; padding:20px;'>");
        out.println("<h2>Error Processing Order</h2>");
        out.println("<p>" + e.getMessage() + "</p>");
        out.println("<a href='../home-page/homepage.jsp'>Go Back</a>");
        out.println("</div>");
        e.printStackTrace();
    } finally {
        // Always close resources in finally block
        if (psInsert != null) try { psInsert.close(); } catch (SQLException ignore) {}
        if (psDelete != null) try { psDelete.close(); } catch (SQLException ignore) {}
        if (conn != null) try { conn.close(); } catch (SQLException ignore) {}
    }
%>

</body>
</html>