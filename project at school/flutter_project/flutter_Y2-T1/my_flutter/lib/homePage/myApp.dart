// ignore: file_names
import 'package:flutter/material.dart';
import 'package:my_flutter/homePage/NavBar.dart';
import 'package:my_flutter/paga/Profile_page.dart';
import 'package:my_flutter/paga/Setting_page.dart';
import 'package:my_flutter/screen/Home.dart';
import 'package:my_flutter/homePage/Logoutpage.dart';

List<Widget> pages = [
  Home(),
  ProfilePage(),
  SettingPage(),
  Logoutpage(),
];

// ignore: must_be_immutable
class MyApp extends StatelessWidget {
  MyApp({super.key});
  int _currentIndex = 0;



  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      debugShowCheckedModeBanner: false,
      home: Scaffold(
        drawer: const Navbar(),
        appBar: AppBar(
          backgroundColor: const Color.fromARGB(255, 5, 211, 12),
          title: const Text(
            "FNS & 2CW2",
            style: TextStyle(color: Colors.white),
          ),
        ),
        body: Center(
          child: Text(
            "ທ ກົ້ງເມັ່ງ  ທໍ່ 2cw2",
            style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold),
          ),
        ),
        bottomNavigationBar: BottomNavigationBar(
          type: BottomNavigationBarType.fixed,
          backgroundColor: Color.fromARGB(255, 26, 149, 210),
          // elevation: 5,
          // surfaceTintColor: Colors.transparent,
          selectedItemColor: Color.fromARGB(255, 5, 211, 12),
          unselectedItemColor: Colors.grey,
          currentIndex: 3,
       

          items: (const [
            BottomNavigationBarItem(
              icon: Icon(Icons.home),
              label: "Home",
            ),
            BottomNavigationBarItem(
              icon: Icon(Icons.person),
              label: "Profile",
            ),
            BottomNavigationBarItem(
              icon: Icon(Icons.settings),
              label: "Settings",
            ),
            BottomNavigationBarItem(
              icon: Icon(Icons.menu),
              label: "menu",
            ),
          ]),
        ),
      ),
    );
  }

}
