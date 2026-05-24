import 'package:flutter/material.dart';

class Lab6 extends StatelessWidget {
  const Lab6({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
         body: Padding( 
          padding: EdgeInsets.all(16.0), 
          child: Column( 
            crossAxisAlignment: CrossAxisAlignment.start, 
            children: [ 
              TextField( 
                decoration: InputDecoration( 
                  labelText: 'ຊື່ຜູ້ໃຊ້', 
                  border: OutlineInputBorder(), 
                ), 
              ), 
              SizedBox(height: 16.0), 
              TextField( 
                decoration: InputDecoration( 
                  labelText: 'ອີເມວ', 
                  border: OutlineInputBorder(), 
                ), 
              ), 
              SizedBox(height: 16.0), 
              TextField( 
                decoration: InputDecoration( 
                  labelText: 'ລະຫັດຜ່ານ', 
                  border: OutlineInputBorder(), 
                ), 
                obscureText: true, 
              ), 
              SizedBox(height: 16.0), 
              TextButton( 
                child: Text('ລົງທະບຽນ'), 
                onPressed: () {}, 
              ), 
            ], 
          ),
        ),
    );

  }
}