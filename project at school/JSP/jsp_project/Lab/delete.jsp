<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session page</title>
</head>
<body>
    <%  

    session.removeAttribute("sFirstName");
    session.removeAttribute("sLastName");
    session.removeAttribute("sEmail");
    session.removeAttribute("sPassword");
    session.removeAttribute("sBirthdate");

    String strFname= String.valueOf( session.getAttribute("sFirstName"));
    String strLname= String.valueOf( session.getAttribute("sLastName"));
    String strEmail = String.valueOf( session.getAttribute("sEmail"));
    String strPassword = String.valueOf( session.getAttribute("sPassword"));
    String strBirthdate = String.valueOf( session.getAttribute("sBirthdate"));

    out.println("my firstName is : " + strFname + "<br>");
    out.println("my lastName is : " + strLname); 
    out.println("<br> my email is : " + strEmail);
    out.println("<br> my password is : " + strPassword);
    out.println("<br> my birthdate is : " + strBirthdate);



    %>
     <h2>form page</h2>
     <a href="classwork.jsp">go to form</a>
   
</body>
</html>