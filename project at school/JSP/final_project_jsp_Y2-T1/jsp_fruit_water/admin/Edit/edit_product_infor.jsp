<%@ page language="java" contentType="text/html; charset=UTF-8" pageEncoding="UTF-8"%>
<%@ page import="java.sql.*, java.io.*" %>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <style>
        /* Reusing your provided styles */
        body { font-family: Arial, sans-serif; background-color: #f5f5f5; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .container { background-color: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); width: 100%; max-width: 500px; padding: 30px; }
        h2 { text-align: center; color: #333; }
        .form-group { margin-bottom: 20px; }
        label { display: block; font-weight: bold; margin-bottom: 8px; }
        input[type="text"], input[type="number"] { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        .image-preview { border: 2px dashed #ccc; padding: 20px; text-align: center; margin-bottom: 10px; background-color: #f9f9f9; }
        .image-preview img { max-width: 100%; max-height: 200px; }
        .choose-image-btn { background-color: #4ade80; color: white; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer; }
        .button-group { display: flex; justify-content: space-between; margin-top: 30px; }
        button { padding: 10px 20px; border-radius: 4px; cursor: pointer; font-weight: bold; flex: 1; margin: 0 5px; border: none; }
        .submit-btn { background-color: #4ade80; color: white; }
        .cancel-btn { background-color: #e0e0e0; }
        .success { color: green; text-align: center; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Product Information</h2>
        
        <%
            // 1. Get the ID from the POST request (from homepage.jsp)
            String productId = request.getParameter("productId");
            
            String name = "";
            String price = "";
            String image = "";

            try {
                Class.forName("com.mysql.cj.jdbc.Driver");
                Connection conn = DriverManager.getConnection("jdbc:mysql://localhost:3306/fruit_water", "root", "Kuv#1234");

                // --- PART A: HANDLE THE UPDATE (If form is submitted) ---
                if ("POST".equalsIgnoreCase(request.getMethod()) && request.getParameter("updateTrigger") != null) {
                    String newName = request.getParameter("fruitName");
                    String newPrice = request.getParameter("fruitPrice");
                    String newImageName = request.getParameter("imageName");
                    
                    // Logic: If user didn't choose a new image, keep the old one
                    String finalImage = (newImageName != null && !newImageName.isEmpty()) 
                                        ? "image/" + newImageName 
                                        : request.getParameter("existingImage");

                    String updateSql = "UPDATE product_tb SET name=?, price=?, image=? WHERE Product_ID=?";
                    PreparedStatement ups = conn.prepareStatement(updateSql);
                    ups.setString(1, newName);
                    ups.setString(2, newPrice);
                    ups.setString(3, finalImage);
                    ups.setString(4, productId);
                    
                    ups.executeUpdate();
                    
                }

                // --- PART B: FETCH CURRENT DETAILS (To fill the form) ---
                String fetchSql = "SELECT * FROM product_tb WHERE Product_ID = ?";
                PreparedStatement ps = conn.prepareStatement(fetchSql);
                ps.setString(1, productId);
                ResultSet rs = ps.executeQuery();

                if (rs.next()) {
                    name = rs.getString("name");
                    price = rs.getString("price");
                    image = rs.getString("image");
                }
                conn.close();
                
            } catch (Exception e) {
                out.println("<p style='color:red'>Error: " + e.getMessage() + "</p>");
            }
        %>

        <form action="edit_product_infor.jsp" method="post">
            <input type="hidden" name="productId" value="<%= productId %>">
            <input type="hidden" name="existingImage" value="<%= image %>">
            <input type="hidden" name="updateTrigger" value="true">

            <div class="form-group">
                <div class="image-preview">
                    <img id="previewImg" src="../../<%= image %>" alt="Current Image">
                </div>
                <button type="button" class="choose-image-btn" onclick="document.getElementById('imageInput').click()">Change Image</button>
                <input type="file" id="imageInput" onchange="updateName()">
                <input type="hidden" name="imageName" id="imageName">
                <p id="display" style="font-size: 12px; color: #666;">Current Path: <%= image %></p>
            </div>
            
            <div class="form-group">
                <label>Product Name</label>
                <input type="text" name="fruitName" value="<%= name %>" required>
            </div>
            
            <div class="form-group">
                <label>Price (kip)</label>
                <input type="number" name="fruitPrice" value="<%= price %>" required>
            </div>

            <div class="button-group">
                <button type="button" class="cancel-btn" onclick="window.location.href='../home-page/homepage.jsp'">Cancel</button>
                <button type="submit" class="submit-btn" onclick="alert('Product Updated Successfully!')">Save Changes</button>
            </div>
        </form>
    </div>

    <script>
        function updateName() {
            var fileInput = document.getElementById('imageInput');
            var hiddenInput = document.getElementById('imageName');
            var display = document.getElementById('display');
            var previewImg = document.getElementById('previewImg');

            if (fileInput.files.length > 0) {
                var file = fileInput.files[0];
                hiddenInput.value = file.name;
                display.innerHTML = "New Image selected: " + file.name;
                
                var reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        }
    </script>
</body>
</html>