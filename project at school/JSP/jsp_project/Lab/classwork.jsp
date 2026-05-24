<%@ page language="java" contentType="text/html; charset=UTF-8" pageEncoding="UTF-8"%>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>JSP Page</title>
    
</head>
<style>
.main{
    position:relative;
    line-height: 25px;
}
input{

    position: absolute;
    left : 100px;
}
form{
    margin-bottom: 35px;
}
.ur_name{
    display:flex;
    justify-content: space-between;
    font-family: saysettha OT;
}
</style>
<body style="background-color :rgb(254, 205, 254)">
    <div class="main" style="height: 450px; width: 450px; background-color: rgb(169, 255, 169); margin: 1rem auto; padding:1rem; ">
    <h1 style="text-align : center">welcome to JSP 2cw2</h1>
    <div class ="ur_name">
     <h2>ທ ກົ້ງເມັ່ງ ທໍ່</h2>
     <h2>ທ ເຈ່ຍ ເຮີ</h2>
    </div>
   
    <form method ="post" action ="#">
        firstName: <input type="text" name="fn"><br>
        lastName: <input type="text" name="ln"><br>
        Email: <input type="text" name="email"><br> 
        Password: <input type="password" name="password"><br>
        birthdate: <input type="date" name="bdate"><br>

        <input type="submit" value="Submit">
    </form>
    <%
    String firstName = request.getParameter("fn");
    String lastName = request.getParameter("ln");
    String email = request.getParameter("email");
    String password = request.getParameter("password");
    String birthdate = request.getParameter("bdate");

    session.setAttribute("sFirstName", firstName);
    session.setAttribute("sLastName", lastName);
    session.setAttribute("sEmail", email);
    session.setAttribute("sPassword", password);        
    session.setAttribute("sBirthdate", birthdate);      

    %>
    <h3> Creatae Session:</h3>
    <a href="view.jsp">click view</a>
    
</body>
</html>