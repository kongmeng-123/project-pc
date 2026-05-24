<%@ page language="java" contentType="text/html; charset=UTF-8" pageEncoding="UTF-8"%>
<%@ page import="java.sql.*, java.io.*" %>
<!DOCTYPE html>
<html>
<head>
    <title>Product Information</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            
            background-color: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0 ;
        }
        
        .container {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
            padding: 30px;
            
        }
        
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-size: 24px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
            color: #333;
        }
        
        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            box-sizing: border-box;
        }
        
        .image-upload {
            margin-bottom: 20px;
        }
        
        .image-preview {
            border: 2px dashed #ccc;
            border-radius: 4px;
            padding: 20px;
            text-align: center;
            margin-bottom: 10px;
            position: relative;
            background-color: #f9f9f9;
            display:flex;
            justify-content: center;
        }
        
        .image-preview img {
            max-width: 100%;
            max-height: 200px;
            display: none;
        }
        
        .image-preview .icon {
            font-size: 48px;
            color: #ccc;
            margin-bottom: 10px;
        }
        
        .choose-image-btn {
            background-color: #4ade80;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }
        
        .choose-image-btn:hover {
            background-color: #29D066;
        }
        
        #imageInput {
            display: none;
        }
        
        .button-group {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }
        
        button {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            flex: 1;
            margin: 0 5px;
        }
        
        .cancel-btn {
            background-color: #e0e0e0;
            color: #333;
        }
        
        .cancel-btn:hover {
            background-color: #d0d0d0;
        }
        
        .submit-btn {
            background-color: #4ade80;
            color: white;
        }
        
        .submit-btn:hover {
            background-color: #4ade80;
        }
        
        .success {
            color: green;
            font-weight: bold;
            text-align: center;
            margin-bottom: 15px;
        }
        
        .error {
            color: red;
            font-weight: bold;
            text-align: center;
            margin-bottom: 15px;
        }
        
        #display {
            margin-top: 10px;
            color: #666;
            font-size: 14px;
        }
        #back_btn{
           position:Absolute;
           left: 50px;
           bottom: 50px;
        }
        #back_btn>button{
            background-color:#4ade80;
            box-shadow: 2px 4px 2px black;
            color:white;
        }
        #back_btn>button:hover{
            background-color:#29D066;
            
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Product Information</h2>
        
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
                        Connection conn = DriverManager.getConnection("jdbc:mysql://localhost:3306/fruit_water", "root", "Kuv#1234");
                        
                        // 2. Prepare SQL
                        String sql = "INSERT INTO product_tb (name, price, image) VALUES (?, ?, ?)";
                        PreparedStatement ps = conn.prepareStatement(sql);
                        ps.setString(1, name);
                        ps.setString(2, price);
                        ps.setString(3, "image/" + fileName);
                        
                        // 3. Execute
                        ps.executeUpdate();
                        conn.close();
                        // out.println("<script>alert(Uploaded successfully!)</script>");
                    } catch (Exception e) {
                        out.println("<p class='error'>Error: " + e.getMessage() + "</p>");
                    }
                }
            }
        %>

        <%-- HTML FORM --%>
        <form action="" method="post">
            <div class="form-group image-upload">
                <div class="image-preview" id="imagePreview">
                    <div class="icon">📷</div>
                    <img id="previewImg" src="" alt="Preview">
                </div>
                <button type="button" class="choose-image-btn" onclick="document.getElementById('imageInput').click()">Choose Image</button>
                <input type="file" id="imageInput" onchange="updateName()">
                <input type="hidden" name="imageName" id="imageName">
                <p id="display">Selected Image: None</p>
            </div>
            
            <div class="form-group">
                <label>Product Detail</label>
                <input type="text" name="fruitName" placeholder="Enter product details" required id="P_detail">
            </div>
            
            <div class="form-group">
                <label>Price</label>
                <input type="number" name="fruitPrice" step="0.01" placeholder="Enter price" required id ="P_price">
            </div>

            <div class="button-group">
                <button type="button" class="cancel-btn" onclick="resetForm()">Cancel</button>
                <button type="submit" class="submit-btn" onclick="success()">Submit</button>
            </div>
        </form>
    </div>
        <a href="../home-page/homepage.jsp" id="back_btn"><button>back</button></a>

    <script>
       
        function updateName() {
             var fileInput = document.getElementById('imageInput');
            var hiddenInput = document.getElementById('imageName');
            var display = document.getElementById('display');
            var previewImg = document.getElementById('previewImg');
            var icon = document.querySelector('.icon');

            if (fileInput.files.length > 0) {
                var file = fileInput.files[0];
                var name = file.name;
                hiddenInput.value = name; // Bridging JS to JSP
                display.innerHTML = "Selected Image: " + name;
                
                // Show image preview
                var reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    previewImg.style.display = 'block';
                    icon.style.display = 'none';
                };
                reader.readAsDataURL(file);
            }
        }

        
        function resetForm() {
            document.querySelector('form').reset();
            document.getElementById('display').innerHTML = "Selected Image: None";
            document.getElementById('previewImg').style.display = 'none';
            document.querySelector('.icon').style.display = 'block';
        }

        function success(){
           let P_detail = document.getElementById("P_detail").value;
           let P_price = document.getElementById("P_detail").value;
           if (P_detail.length != 0 && P_price.length != 0){
              alert("successfully!")
           }
           
        }
        
    </script>
</body>
</html>