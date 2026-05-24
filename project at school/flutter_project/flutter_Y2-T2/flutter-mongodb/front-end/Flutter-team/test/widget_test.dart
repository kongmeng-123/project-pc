// import 'package:flutter/material.dart';
// import 'package:flutter_test/flutter_test.dart';
// import 'package:flutter_login/main.dart'; // ตรวจสอบชื่อโปรเจกต์ให้ตรงนะครับ

// void main() {
//   testWidgets('Login page smoke test', (WidgetTester tester) async {
//     // 1. สั่งให้ Build แอปของเราขึ้นมา
//     // ตรวจสอบว่าใน main.dart ของคุณใช้ชื่อคลาสว่าอะไร (ถ้าใช้ MaterialApp ตรงๆ ให้เรียกครอบ)
//     await tester.pumpWidget(const runApp()); 

//     // 2. ตรวจสอบว่ามีข้อความ "Login" หรือช่องกรอก Username หรือไม่
//     expect(find.text('Login'), findsWidgets);
//     expect(find.byType(TextField), findsAtLeastNWidgets(2)); // ต้องมีช่องกรอกอย่างน้อย 2 ช่อง
    
//     // 3. ตรวจสอบว่ามีปุ่ม Login ไหม
//     expect(find.byType(ElevatedButton), findsOneWidget);
//   });
// }