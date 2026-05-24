import 'package:flutter/material.dart';
import 'package:my_flutter/screen/Home.dart';

void main() {
  runApp(
    MaterialApp(
      title: "my title",
      
      debugShowCheckedModeBanner: false,
      home: Scaffold(
        
        body: Home(),
      ),
    ),
  );
}




