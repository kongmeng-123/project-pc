import 'package:flutter/material.dart'; 
 
class Lab7 extends StatefulWidget { 
  @override 
  _IconStatefulState createState() => _IconStatefulState(); 
} 
 
class _IconStatefulState extends State<Lab7> { 
  bool _iconTapped = false; 
 
  @override 
  Widget build(BuildContext context) { 
    return Scaffold( 
      appBar: AppBar( 

        backgroundColor:Colors.red,
        title: Text('Icon Interaction'), 
      ), 
      body: Center( 
        child: GestureDetector( 
          onTap: () { 
            setState(() { 
              _iconTapped = !_iconTapped; 
            }); 
          }, 
          child: Icon( 
            _iconTapped ? Icons.favorite : Icons.favorite_border, 
            size: 50.0, 
            color: _iconTapped ? Colors.red : null, 
          ), 
        ), 
      ), 
    ); 
  } 
} 
 
 

void main() { 
  runApp(Interaction()); 
} 
 
class Interaction extends StatelessWidget { 
  @override 
  Widget build(BuildContext context) { 
    return MaterialApp( 
      title: 'Interaction', 
      home: Scaffold( 
        appBar: AppBar( 
          title: Text('Interaction'), 
          backgroundColor: Color.fromARGB(255, 206, 26, 26), 
        ), 
        body: Lab7(), 
      ), 
    ); 
  } 
}