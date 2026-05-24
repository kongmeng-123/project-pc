<%@ page language="java" contentType="text/html; charset=UTF-8" pageEncoding="UTF-8"%>
<%@ page import="java.sql.*, java.io.*" %>
<!DOCTYPE html>
<html>
<head>
    <title>Add Fruit Water</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 30px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
    </style>
</head>
<body>

    <h2>Add New Fruit</h2>
    
    <%-- JAVA LOGIC AREA --%>
    <%
        if ("POST".equalsIgnoreCase(request.getMethod())) {
            String name = request.getParameter("fruitName");
            String price = request.getParameter("fruitPrice");
            String fileName = request.getParameter("imageName"); // Grabbed from hidden field

            if (name != null && fileName != null) {
                try {
                    // 1. Database Connection
                    Class.forName("com.mysql.cj.jdbc.Driver");
                    Connection conn = DriverManager.getConnection("jdbc:mysql://localhost:3306/fruit_water", "root", "Kuv#123");
                    
                    // 2. Prepare SQL
                    String sql = "INSERT INTO product_tb (name, price, image) VALUES (?, ?, ?)";
                    PreparedStatement ps = conn.prepareStatement(sql);
                    ps.setString(1, name);
                    ps.setString(2, price);
                    ps.setString(3, "image/" + fileName);
                    
                    // 3. Execute
                    ps.executeUpdate();
                    conn.close();
                    out.println("<p class='success'>Uploaded successfully!</p>");
                } catch (Exception e) {
                    out.println("<p class='error'>Error: " + e.getMessage() + "</p>");
                }
            }
        }
    %>

    <%-- HTML FORM --%>
    <form action="" method="post">
        <div class="form-group">
            <label>Fruit Name:</label>
            <input type="text" name="fruitName" required>
        </div>
        
        <div class="form-group">
            <label>Price:</label>
            <input type="number" name="fruitPrice" step="0.01" required>
        </div>

        <div class="form-group">
            <label>Select Image:</label>
            <input type="file" id="imageInput" onchange="updateName()">
            <input type="hidden" name="imageName" id="imageName">
        </div>

        <p id="display">Selected Image: None</p>
        
        <button type="submit">Insert into Database</button>
    </form>

    <script>
        function updateName() {
            var fileInput = document.getElementById('imageInput');
            var hiddenInput = document.getElementById('imageName');
            var display = document.getElementById('display');

            if (fileInput.files.length > 0) {
                var name = fileInput.files[0].name;
                hiddenInput.value = name; // Bridging JS to JSP
                display.innerHTML = "Selected Image: " + name;
            }
        }
    </script>

</body>
</html>