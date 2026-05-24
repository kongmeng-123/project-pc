import 'package:flutter/material.dart';

void main() {
  runApp(const MyApp());
}

class MyApp extends StatelessWidget {
  const MyApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      debugShowCheckedModeBanner: false,
      theme: ThemeData(primarySwatch: Colors.blue),
      home: const HomePage(),
    );
  }
}

// 1. Home Page (The Left Image in your photo)
class HomePage extends StatelessWidget {
  const HomePage({super.key});

  final String imageUrl = 'https://upload.wikimedia.org/wikipedia/commons/thumb/e/e5/Pha_That_Luang_Vientiane_Laos.jpg/640px-Pha_That_Luang_Vientiane_Laos.jpg';
  final String description = 'ພະທາດຫຼວງ ວຽງຈັນ (Pha That Luang)';

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('ໜ້າຫຼັກ (Home)'),
        backgroundColor: const Color(0xFF5D9CEC), // Matching the blue in your photo
      ),
      body: ListView(
        children: [
          GestureDetector(
            onTap: () {
              Navigator.push(
                context,
                MaterialPageRoute(
                  builder: (context) => DetailPage(img: imageUrl, desc: description),
                ),
              );
            },
            child: Container(
              margin: const EdgeInsets.all(10),
              color: Colors.orangeAccent.withOpacity(0.3), // Matches the orange tint in your photo
              child: Row(
                children: [
                  // Image on the Left
                  Image.network(
                    imageUrl,
                    width: 100,
                    height: 80,
                    fit: BoxFit.cover,
                  ),
                  const SizedBox(width: 15),
                  // Description on the Right
                  Expanded(
                    child: Text(
                      description,
                      style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                    ),
                  ),
                ],
              ),
            ),
          ),
        ],
      ),
    );
  }
}

// 2. Detail Page (The Right Image in your photo)
class DetailPage extends StatelessWidget {
  final String img;
  final String desc;

  const DetailPage({super.key, required this.img, required this.desc});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('ລາຍລະອຽດ (Detail)'),
      ),
      body: Padding(
        padding: const EdgeInsets.all(20.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Description Text at the TOP
            Text(
              "ລາຍລະອຽດ: $desc\n\nThis is a gold-covered large Buddhist stupa in the centre of the city of Vientiane, Laos.",
              style: const TextStyle(fontSize: 16),
            ),
            const SizedBox(height: 30),
            // Image BELOW the description
            Center(
              child: Image.network(
                img,
                width: 300,
                fit: BoxFit.contain,
              ),
            ),
          ],
        ),
      ),
    );
  }
}