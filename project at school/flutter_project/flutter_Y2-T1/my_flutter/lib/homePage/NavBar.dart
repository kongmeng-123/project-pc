// ignore: file_names
import 'package:flutter/material.dart';
import 'package:my_flutter/homePage/myApp.dart';

class Navbar extends StatelessWidget {
  const Navbar({super.key});

  @override
  Widget build(BuildContext context) {
    return Drawer(
      child: ListView(
        children: [
          UserAccountsDrawerHeader(
              decoration: BoxDecoration(color: Color.fromARGB(255, 5, 211, 12)),
              accountName: Text("Kongmeng thor"),
              accountEmail: Text("kongmeng@gmail.com"),
              currentAccountPicture: CircleAvatar(
                  child: ClipOval(
                child: Image.asset(
                  "assets/kuvliduab1.jpg",
                  fit: BoxFit.cover,
                  width: 90,
                  height: 90,
                ),
              ))),
          ListTile(
            leading: Icon(Icons.home),
            title: Text("Home"),
            onTap: () {
              Navigator.push(
                context,
                MaterialPageRoute(builder: (context) => MyApp()),
              );
            },
          ),
          ListTile(
            leading: Icon(Icons.person),
            title: Text("Profile"),
            onTap: () {
              Navigator.push(
                context,
                MaterialPageRoute(builder: (context) => MyApp()),
              );
            },
          ),
          ListTile(
            leading: Icon(Icons.settings),
            title: Text("Settings"),
            onTap: () {
              Navigator.push(
                context,
                MaterialPageRoute(builder: (context) => MyApp()),
              );
            },
          ),
          ListTile(
            leading: Icon(Icons.logout),
            title: Text("Logout"),
            onTap: () {},
          )
        ],
      ),
    );
  }
}
