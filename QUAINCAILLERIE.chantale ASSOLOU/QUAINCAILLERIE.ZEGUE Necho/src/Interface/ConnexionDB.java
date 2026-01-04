/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Classes/Class.java to edit this template
 */
package Interface;
import java.sql.Connection;
import java.sql.DriverManager;
import java.sql.PreparedStatement;
import java.sql.SQLException;
/**
 *
 * @author Necho
 */
public class ConnexionDB {
    public Connection conn ;
    public static void main(String[] args) {
    try {
        //création d’une instance de l’objet driver
        Class.forName("com.mysql.jdbc.Driver");
        System.out.println("DRIVER OK ! ");
        String url ="jdbc:mysql://localhost:3306/quincaillerie?characterEncoding=UTF-8";
        String user = "root";
        String passwd = "";
           Connection conn = DriverManager.getConnection(url, user, passwd);
        System.out.println("Connection effective !");
       }
    catch (Exception e) {
    e.printStackTrace();
        }
    }

    
    


 

        
    }


