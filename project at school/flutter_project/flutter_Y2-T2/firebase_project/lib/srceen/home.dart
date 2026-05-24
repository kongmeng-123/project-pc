import 'package:flutter/material.dart';
import 'package:flutter_demo/srceen/login.dart';
import 'package:flutter_demo/srceen/register.dart';

class HomeScreen extends StatelessWidget {
  const HomeScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: Text("login && register")),
      body: Padding(
        padding: const EdgeInsets.all(8.0),
        child: Column(
          children: [
            Image.asset("assets/images/logo.png", width: 400, height: 400),
            SizedBox(
              width: double.infinity, // 👈 makes button full width
              child: ElevatedButton.icon(
                onPressed: () {
                  Navigator.pushReplacement(
                    context,
                    MaterialPageRoute(
                      builder: (context) {
                        return RegisterScreen();
                      },
                    ),
                  );
                },
                icon: const Icon(Icons.add),
                label: const Text(
                  "ສ້າງບັນຊີຜູ້ໃຊ້",
                  style: TextStyle(fontSize: 20),
                ),
              ),
            ),
            SizedBox(
              width: double.infinity,
              child: ElevatedButton.icon(
                icon: Icon(Icons.login),
                onPressed: () {
                  Navigator.pushReplacement(
                    context,
                    MaterialPageRoute(
                      builder: (context) {
                        return LoingScreen();
                      },
                    ),
                  );
                },
                label: Text("ເຂົ້າສູ່ລະບົບ", style: TextStyle(fontSize: 20)),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
