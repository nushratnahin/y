import React from 'react';
import { Routes, Route, Navigate } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';
import ProtectedRoute from '../components/ProtectedRoute';
import Navbar from '../components/Navbar';

// Pages
import Login from '../pages/Login';
import Dashboard from '../pages/Dashboard';
import Books from '../pages/Books';
import AddBook from '../pages/AddBook';
import EditBook from '../pages/EditBook';
import Students from '../pages/Students';
import StudentDetails from '../pages/StudentDetails';
import AddStudent from '../pages/AddStudent';
import IssueBook from '../pages/IssueBook';
import ReturnBook from '../pages/ReturnBook';

const AppRouter = () => {
  const { user, loading } = useAuth();

  if (loading) {
    return (
      <div className="min-h-screen flex items-center justify-center">
        <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
      </div>
    );
  }

  return (
    <>
      {user && <Navbar />}
      <div className={user ? 'pt-16' : ''}>
        <Routes>
          <Route path="/login" element={!user ? <Login /> : <Navigate to="/dashboard" />} />
          
          <Route path="/" element={<Navigate to="/dashboard" />} />
          
          <Route path="/dashboard" element={
            <ProtectedRoute>
              <Dashboard />
            </ProtectedRoute>
          } />
          
          <Route path="/books" element={
            <ProtectedRoute>
              <Books />
            </ProtectedRoute>
          } />
          
          <Route path="/books/add" element={
            <ProtectedRoute>
              <AddBook />
            </ProtectedRoute>
          } />
          
          <Route path="/books/edit/:id" element={
            <ProtectedRoute>
              <EditBook />
            </ProtectedRoute>
          } />
          
          <Route path="/students" element={
            <ProtectedRoute>
              <Students />
            </ProtectedRoute>
          } />
          
          <Route path="/students/:id" element={
            <ProtectedRoute>
              <StudentDetails />
            </ProtectedRoute>
          } />
          
          <Route path="/students/add" element={
            <ProtectedRoute>
              <AddStudent />
            </ProtectedRoute>
          } />
          
          <Route path="/issue" element={
            <ProtectedRoute>
              <IssueBook />
            </ProtectedRoute>
          } />
          
          <Route path="/return" element={
            <ProtectedRoute>
              <ReturnBook />
            </ProtectedRoute>
          } />
        </Routes>
      </div>
    </>
  );
};

export default AppRouter;