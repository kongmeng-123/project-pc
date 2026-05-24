import 'package:flutter/material.dart';

class Lab5 extends StatelessWidget {
  const Lab5({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
        body: ListView( 
          children: [ 
            Padding( 
              padding: EdgeInsets.all(16.0), 
              child: Column( 
                crossAxisAlignment: CrossAxisAlignment.start, 
                children: [ 
                  Text( 
                    'ສິນຄ້າ 1', 
                    style: TextStyle( 
                      fontSize: 24.0, 
                      fontWeight: FontWeight.bold, 
                    ), 
                  ), 
                  SizedBox(height: 8.0), 
                  Text( 
                    '10.000 ກີບ', 
                    style: TextStyle( 
                      fontSize: 20.0, 
                      color: Colors.red, 
                    ), 
                  ), 
                  SizedBox(height: 8.0), 
                  Text( 
                    'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed euismod, ex quis accumsan dapibus, nisl urna  ', 
                    style: TextStyle( 
                      fontStyle: FontStyle.italic, 
                      fontSize: 16.0, 
                    ), 
                  ),  
 
                ], 
              ), 
            ), 
            Padding( 
              padding: EdgeInsets.all(16.0), 
              child: Column( 
                crossAxisAlignment: CrossAxisAlignment.start, 
                children: [ 
                  Text( 
                    '\ສິນຄ້າ 2', 
                    style: TextStyle( 
                      fontSize: 24.0, 
                      fontWeight: FontWeight.bold, 
                    ), 
                  ), 
                  SizedBox(height: 8.0), 
                  Text( 
                    '\50.000 ກີບ', 
                    style: TextStyle( 
                      fontSize: 20.0, 
                      color: Colors.red, 
                    ), 
                  ), 
                  SizedBox(height: 8.0), 
                  Text( 
                    'Lorem ipsum dolor sit amet, consectetur, adipiscing elit. Sed euismod, ex quis accumsan dapibus, nisl urna adipiscing elit. Sed euismod, ex quis accumsan dapibus, nisl urna adipiscing elit. Sed euismod, ex quis accumsan dapibus, nisl urna adipiscing elit. Sed euismod, ex quis accumsan dapibus, nisl urna adipiscing elit. Sed euismod, ex quis accumsan dapibus, nisl urna adipiscing elit. Sed euismod, ex quis accumsan dapibus, nisl urna adipiscing elit. Sed euismod, ex quis accumsan dapibus, nisl urna  ', 
                    style: TextStyle( 
                      fontStyle: FontStyle.italic, 
                      fontSize: 16.0, 
                    ), 
 
                  ), 
                ], 
              ), 
            ), 
          ], 
        ),
    );
  }
}