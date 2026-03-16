import React from 'react';

function App() {
  return (
    <div style={{ 
      backgroundColor: 'white',
      minHeight: '100vh',
      padding: '20px',
      fontFamily: 'Arial, sans-serif'
    }}>
      <h1 style={{ color: '#333' }}>📚 Library Management System</h1>
      <p style={{ color: '#666' }}>Application is running!</p>
      
      <div style={{ marginTop: '20px' }}>
        <h2>Quick Links:</h2>
        <ul>
          <li><a href="/login" style={{ color: 'blue' }}>Login</a></li>
          <li><a href="/dashboard" style={{ color: 'blue' }}>Dashboard</a></li>
          <li><a href="/books" style={{ color: 'blue' }}>Books</a></li>
        </ul>
      </div>
    </div>
  );
}

export default App;