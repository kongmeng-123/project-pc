<%@ page import="java.sql.*" %>
<%
int orderId = Integer.parseInt(request.getParameter("like_Id"));

try {
    Class.forName("com.mysql.cj.jdbc.Driver");
    Connection conn = DriverManager.getConnection(
        "jdbc:mysql://localhost:3306/fruit_water?useUnicode=true&characterEncoding=UTF-8",
        "root",
        "Kuv#1234"
    );

    PreparedStatement ps = conn.prepareStatement(
        "DELETE FROM LIKE_tb WHERE LIKE_ID = ?"
    );
    ps.setInt(1, orderId);
    ps.executeUpdate();

    ps.close();
    conn.close();

    response.sendRedirect("accountpage.jsp");

} catch (Exception e) {
    out.println("Error: " + e.getMessage());
}
%>
