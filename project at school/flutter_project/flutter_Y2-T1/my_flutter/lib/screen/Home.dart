// ignore: file_names
// ignore: file_names

import 'package:flutter/material.dart';
import '../homePage/myApp.dart';

class Home extends StatelessWidget {
  const Home({super.key});

  @override
  Widget build(BuildContext context) {
    return Container(
      decoration: BoxDecoration(
        gradient: LinearGradient(
          begin: Alignment.topCenter,
          end: Alignment.bottomCenter,
          colors: [
            Color.fromARGB(255, 233, 241, 137),
            Color.fromARGB(255, 249, 152, 140),
          ],
        ),
      ),
      child: Center(
        child: Column(
          children: [
            SizedBox(
              height: 80,
            ),
            Image.asset("assets/logo_FNS.png", width: 200, height: 200),
            SizedBox(
              height: 20,
            ),
            Text(
              "welcome to FNS & 2CW2 ",
              style: TextStyle(fontSize: 30, fontWeight: FontWeight.bold),
            ),
            SizedBox(
              height: 40,
            ),
            Padding(
              padding: const EdgeInsets.fromLTRB(180, 10, 180, 10),
              child: TextField(
                decoration: InputDecoration(
                  border: OutlineInputBorder(
                      borderRadius: BorderRadius.circular(30)),
                  labelText: "Enter user name",
                ),
              ),
            ),
            SizedBox(
              height: 20,
            ),
            Padding(
              padding: const EdgeInsets.fromLTRB(180, 0, 180, 10),
              child: TextField(
                decoration: InputDecoration(
                  border: OutlineInputBorder(
                      borderRadius: BorderRadius.circular(30)),
                  labelText: "Enter password",
                ),
              ),
            ),
            SizedBox(
              height: 40,
            ),
            Padding(
              padding: const EdgeInsets.only(left: 260),
              child: Row(
                children: [
                  ElevatedButton(
                    onPressed: () {
                      Navigator.push(
                        context,
                        MaterialPageRoute(builder: (context) => MyApp()),
                      );
                    },
                    
                    style: ButtonStyle(
                      backgroundColor: WidgetStatePropertyAll(
                          const Color.fromARGB(255, 5, 211, 12)),
                      minimumSize: WidgetStatePropertyAll(
                        Size(115, 50),
                      ),
                    ),
                    child: Text(
                      "log in",
                      style: TextStyle(color: Colors.white, fontSize: 18),
                    ),
                  ),
                  SizedBox(
                    width: 20,
                  ),
                  ElevatedButton(
                    onPressed: () {},
                    style: ButtonStyle(
                      backgroundColor: WidgetStatePropertyAll(Colors.grey[300]),
                      minimumSize: WidgetStatePropertyAll(
                        Size(100, 50),
                      ),
                    ),
                    child: Text(
                      "sign up",
                      style: TextStyle(color: Colors.black, fontSize: 18),
                    ),
                  )
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }
}
