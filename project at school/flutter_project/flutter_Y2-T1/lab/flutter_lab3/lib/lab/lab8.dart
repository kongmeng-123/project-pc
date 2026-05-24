import 'package:flutter/material.dart'; 
 
void main() { 
  runApp(const Lab8()); 
} 
 
class Lab8 extends StatelessWidget { 
  const Lab8({Key? key}) : super(key: key); 
 
  @override 
  Widget build(BuildContext context) { 
    return MaterialApp( 
      title: 'Flutter Login UI', 
      theme: ThemeData( 
        primarySwatch: Colors.blue, 
      ), 
      home: const LoginPage(), 
    ); 
  } 
} 
 
class LoginPage extends StatefulWidget { 
  const LoginPage({Key? key}) : super(key: key); 
 
  @override 
  State<LoginPage> createState() => _LoginPageState(); 
} 
 
class _LoginPageState extends State<LoginPage> { 
  final _formKey = GlobalKey<FormState>(); 
  final _usernameController = TextEditingController(); 
  final _passwordController = TextEditingController(); 
 
  @override 
  Widget build(BuildContext context) { 
    return Scaffold( 
      appBar: AppBar( 
        
        title: const Text('ເຂົ້າລະບົບ'), 
        backgroundColor: Colors.blue, 
      ), 
      body: Center( 
        child: SingleChildScrollView( 
          // allows scrolling if content overflows 
          child: Padding( 
            padding: const EdgeInsets.all(16.0), 
            child: Form( 
              key: _formKey, 
              child: Column( 
                mainAxisAlignment: MainAxisAlignment.center, 
                children: <Widget>[ 
                  Image.asset( 
                    'assets/fnslogo.png', // Replace with your image path 
                    height: 300, // Adjust size as needed 
                    width: 400, 
                  ), 
                  const SizedBox(height: 20), 
                  TextFormField( 
                    controller: _usernameController, 
                    decoration: const InputDecoration( 
                      labelText: 'ຊື່ຜູ້ໃຊ້', 
                      prefixIcon: Icon(Icons.person), 
                      border: OutlineInputBorder(), 
                    ), 
                    validator: (value) { 
                      if (value == null || value.isEmpty) { 
                        return 'ກະລຸນາປ້ອນຊື່ຜູ້ໃຊ້'; 
                      } 
                      return null; 
                    }, 
                  ), 
                  const SizedBox(height: 20), 
                  TextFormField( 
                    controller: _passwordController, 
                    obscureText: true, 
                    decoration: const InputDecoration( 
                      labelText: 'ລະຫັດຜ່ານ', 
                      prefixIcon: Icon(Icons.lock), 
                      border: OutlineInputBorder(), 
                    ), 
                    validator: (value) { 
                      if (value == null || value.isEmpty) { 
                        return 'ກະລຸນາປ້ອນລະຫັດຜ່ານ'; 
                      } 
                      return null; 
                    }, 
                  ), 
                  const SizedBox(height: 20), 
                  ElevatedButton( 
                    onPressed: () { 
                      if (_formKey.currentState!.validate()) { 
                        // Process login 
                        String username = _usernameController.text; 
                        String password = _passwordController.text; 
                        // Implement your login logic here 
                        ScaffoldMessenger.of(context).showSnackBar( 
                          SnackBar( 
                              content: Text( 
                                  'Username: $username, Password: $password')), 
                        ); 
                      } 
                    }, 
                    child: const Text('ເຂົ້າລະບົບ'), 
                  ), 
                  const SizedBox(height: 10), 
                  TextButton( 
                    onPressed: () { 
                      // Navigate to registration page 
                      // Replace with your registration logic 
                      Navigator.push( 
                        context, 
                        MaterialPageRoute( 
                            builder: (context) => const RegistrationPage()), 
                      ); 
                    }, 
                    child: const Text('ລົງທະບຽນ'), 
                  ), 
                ], 
              ), 
            ), 
          ), 
        ), 
      ), 
    ); 
  } 
} 
 
// Dummy Registration Page (Replace with your actual registration page) 
class RegistrationPage extends StatelessWidget { 
  const RegistrationPage({Key? key}) : super(key: key); 
 
  @override 
  Widget build(BuildContext context) { 
    return Scaffold( 
      appBar: AppBar(title: const Text('ລົງທະບຽນ')), 
      body: const Center(child: Text('ໜ້າລົງທະບຽນ')), 
    ); 
  } 
} 