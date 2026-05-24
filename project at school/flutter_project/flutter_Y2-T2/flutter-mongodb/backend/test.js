//test register

// fetch('http://localhost:3000/api/auth/register', {
//   method: 'POST',
//   headers: { 'Content-Type': 'application/json' },
//   body: JSON.stringify({ 
//     name: 'Test', 
//     email: 'test123@test.com', 
//     password: '123456' 
//   })
// }).then(r => r.json()).then(console.log)


//test login 

fetch('http://localhost:3000/api/auth/login', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({ 
    email: 'test123@test.com', 
    password: '123456' 
  })
}).then(r => r.json()).then(console.log)