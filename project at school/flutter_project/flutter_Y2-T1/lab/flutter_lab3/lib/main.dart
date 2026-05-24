import 'package:flutter/material.dart';
import 'package:flutter_lab/lab/lab10.dart';
import 'package:flutter_lab/lab/lab3.dart';
import 'package:flutter_lab/lab/lab4.dart';
import 'package:flutter_lab/lab/lab5.dart';
import 'package:flutter_lab/lab/lab6.dart';
import 'package:flutter_lab/lab/lab7.dart';
import 'package:flutter_lab/lab/lab8.dart';
import 'package:flutter_lab/lab/lab9.dart';
import 'package:flutter_lab/lab/slices.dart';

void main() {
  runApp(MaterialApp(
    home: MyApp(),
  ));
}

// ignore: use_key_in_widget_constructors
class MyApp extends StatelessWidget {
  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        centerTitle: true,
        title: const Text("mr jear her "),

      ),
      
      body: Column(
        
         children: [
          SizedBox.fromSize(size: Size(0, 20)),

          Center(
            child: Text("Homework Lab 3,4,5,6"),
          ),
          SizedBox.fromSize(size: Size(0, 20)),
         
          ElevatedButton(
            onPressed: () {
              Navigator.push(
                context,
                MaterialPageRoute(builder: (context) => Lab3()),
              );
            },
            child: Text("Go to Lab3"),
          ), 
          SizedBox.fromSize(size: Size(0, 20)),

          ElevatedButton(
              onPressed: () {
                // Navigate to Lab4
                 Navigator.push(
                context,
                MaterialPageRoute(builder: (context) => Lab4()),
              );
              },
              child: Text("Go to Lab4"),
            ),
          SizedBox.fromSize(size: Size(0, 20)),

          ElevatedButton(
              onPressed: () {
                // Navigate to Lab5
                Navigator.push(
                context,
                MaterialPageRoute(builder: (context) => Lab5()),
              );
              },
              child: Text("Go to Lab5"),
            ),
          SizedBox.fromSize(size: Size(0, 20)),

          ElevatedButton(
              onPressed: () {
                // Navigate to Lab6
                Navigator.push(
                context,
                MaterialPageRoute(builder: (context) => Lab6()),
              );
              },
              child: Text("Go to Lab6"),
            ),
          SizedBox.fromSize(size: Size(0, 20)),
          ElevatedButton(
              onPressed: () {
                // Navigate to Lab6
                Navigator.push(
                context,
                MaterialPageRoute(builder: (context) => Lab7()),
              );
              },
              child: Text("Go to Lab7"),
            ),
          SizedBox.fromSize(size: Size(0, 20)),
          ElevatedButton(
              onPressed: () {
                // Navigate to Lab6
                Navigator.push(
                context,
                MaterialPageRoute(builder: (context) => Lab8()),
              );
              },
              child: Text("Go to Lab8"),
            ),
          SizedBox.fromSize(size: Size(0, 20)),
          ElevatedButton(
              onPressed: () {
                // Navigate to Lab6
                Navigator.push(
                context,
                MaterialPageRoute(builder: (context) => Lab9()),
              );
              },
              child: Text("Go to Lab9"),
            ),
          SizedBox.fromSize(size: Size(0, 20)),
          ElevatedButton(
              onPressed: () {
                // Navigate to Lab6
                Navigator.push(
                context,
                MaterialPageRoute(builder: (context) => Lab10()),
              );
              },
              child: Text("Go to Lab10"),
            ),
          SizedBox.fromSize(size: Size(0, 20)),
          ElevatedButton(
              onPressed: () {
                // Navigate to Lab6
                Navigator.push(
                context,
                MaterialPageRoute(builder: (context) => SlicePage()),
              );
              },
              child: Text("Go to slices page"),
            ),
          ],
        
      ),
      
    );
  }
}
