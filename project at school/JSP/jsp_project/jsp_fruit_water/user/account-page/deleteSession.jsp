<%
    session.removeAttribute("user_name");
    response.sendRedirect("../../login/index.jsp");
%>
