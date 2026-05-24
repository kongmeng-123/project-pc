import 'package:flutter/material.dart';

void main() {
  runApp(const MyApp());
}

// Main application widget
class MyApp extends StatelessWidget {
  const MyApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'Flutter GridView Demo',
      theme: ThemeData(
        // This is the theme of your application.
        primarySwatch: Colors.blue,
      ),
      home: const MyHomePage(),
      debugShowCheckedModeBanner: false, // Removes the debug banner
    );
  }
}

// Home page widget containing the AppBar and GridView
class MyHomePage extends StatelessWidget {
  const MyHomePage({super.key});

  // Data for grid items: a list of Maps, each containing an icon and a name.
  final List<Map<String, dynamic>> gridItems = const [
    {'icon': Icons.home, 'name': 'Home'},
    {'icon': Icons.contact_mail, 'name': 'Contact'},
    {'icon': Icons.map, 'name': 'Map'},
    {'icon': Icons.phone, 'name': 'Phone'},
    {'icon': Icons.camera_alt, 'name': 'Camera'},
    {'icon': Icons.settings, 'name': 'Setting'},
    {'icon': Icons.photo_album, 'name': 'Album'}, 
    {'icon': Icons.wifi, 'name': 'WiFi'},
  ];

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      // 1. Header with a blue background
      appBar: AppBar(
        title: const Text(
          'Flutter GridView Demo',
          style: TextStyle(color: Colors.white), // White text for contrast
        ),
        backgroundColor: Colors.blue, // Sets the header background to blue
        iconTheme: const IconThemeData(color: Colors.white), // Makes back button white if present
      ),
      // 2. Body with a three-column grid
      body: Padding(
        padding: const EdgeInsets.all(16.0), // Adds padding around the entire grid
        child: GridView.count(
          crossAxisCount: 3, // Creates 3 columns
          crossAxisSpacing: 16.0, // Horizontal space between items
          mainAxisSpacing: 16.0, // Vertical space between items
          // Generate grid item widgets from the data list
          children: List.generate(gridItems.length, (index) {
            return _buildGridItem(
              gridItems[index]['icon'] as IconData,
              gridItems[index]['name'] as String,
            );
          }),
        ),
      ),
    );
  }

  // 3. Custom function to build a single grid item widget
  Widget _buildGridItem(IconData icon, String name) {
    return Card(
      // The Card widget gives the rounded corners and slight shadow automatically.
      color: const Color.fromARGB(255, 86, 229, 58), // Sets the item background to orange
      elevation: 4.0, // Adds a shadow effect
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(12.0), // Rounded corners
      ),
      child: InkWell(
        onTap: () {
          // Add action when the item is tapped
          print('$name tapped!');
        },
        borderRadius: BorderRadius.circular(12.0),
        child: Center(
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center, // Centers content vertically
            children: [
              Icon(
                icon,
                size: 40.0, // Size of the icon
                color: Colors.white, // Icon color
              ),
              const SizedBox(height: 8.0), // Spacing between icon and text
              Text(
                name,
                style: const TextStyle(
                  color: Colors.white, // Text color
                  fontSize: 16.0,
                  fontWeight: FontWeight.bold,
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}