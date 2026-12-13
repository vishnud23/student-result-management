import React, { useState, useEffect } from 'react';
import { 
  Users, BookOpen, LayoutDashboard, LogOut, 
  Search, Plus, Trash2, ChevronRight, GraduationCap,
  ShieldCheck, BarChart3, Moon, Sun
} from 'lucide-react';
import { initialStudents, initialMarks, subjects, calculateResult } from './utils/mockData';

// --- Components ---

const ThemeToggle = ({ darkMode, setDarkMode }) => (
  <button 
    onClick={() => setDarkMode(!darkMode)}
    className="p-2 rounded-full hover:bg-opacity-10 hover:bg-white transition-all"
  >
    {darkMode ? <Sun size={20} className="text-yellow-400" /> : <Moon size={20} className="text-indigo-400" />}
  </button>
);

const Card = ({ children, title, icon: Icon, className = "" }) => (
  <div className={`glass-card p-6 ${className}`}>
    <div className="flex items-center justify-between mb-6">
      <h3 className="text-lg font-bold flex items-center gap-3">
        {Icon && <Icon className="text-indigo-500" size={24} />}
        {title}
      </h3>
    </div>
    {children}
  </div>
);

// --- Pages ---

const Login = ({ onLogin }) => (
  <div className="min-h-screen flex items-center justify-center p-4">
    <div className="glass-card p-10 max-w-lg w-full text-center fade-in">
      <div className="w-20 h-20 bg-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-xl">
        <GraduationCap size={40} className="text-white" />
      </div>
      <h1 className="text-3xl font-extrabold mb-2">EduMetrics</h1>
      <p className="text-sm opacity-60 mb-8 uppercase tracking-widest">Portal Selection</p>
      
      <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
        <button 
          onClick={() => onLogin('admin')}
          className="glass p-6 flex flex-col items-center gap-4 hover:border-indigo-500 transition-all group"
        >
          <div className="w-12 h-12 rounded-xl bg-indigo-500 bg-opacity-20 flex items-center justify-center group-hover:bg-indigo-500 transition-all">
            <ShieldCheck size={24} className="text-indigo-500 group-hover:text-white" />
          </div>
          <div>
            <h4 className="font-bold">Admin Portal</h4>
            <p className="text-xs opacity-50">Manage Students & Marks</p>
          </div>
        </button>
        
        <button 
          onClick={() => onLogin('student')}
          className="glass p-6 flex flex-col items-center gap-4 hover:border-cyan-500 transition-all group"
        >
          <div className="w-12 h-12 rounded-xl bg-cyan-500 bg-opacity-20 flex items-center justify-center group-hover:bg-cyan-500 transition-all">
            <Users size={24} className="text-cyan-500 group-hover:text-white" />
          </div>
          <div>
            <h4 className="font-bold">Student Portal</h4>
            <p className="text-xs opacity-50">View Results & Stats</p>
          </div>
        </button>
      </div>
    </div>
  </div>
);

const Sidebar = ({ view, setView, onLogout, userType }) => {
  const menuItems = userType === 'admin' ? [
    { id: 'dashboard', label: 'Dashboard', icon: LayoutDashboard },
    { id: 'students', label: 'Manage Students', icon: Users },
    { id: 'marks', label: 'Enter Marks', icon: BookOpen },
    { id: 'reports', label: 'All Results', icon: BarChart3 },
  ] : [
    { id: 'my-result', label: 'My Report', icon: GraduationCap },
  ];

  return (
    <div className="sidebar glass">
      <div className="flex items-center gap-3 mb-4">
        <div className="p-2 bg-indigo-600 rounded-lg">
          <GraduationCap size={20} className="text-white" />
        </div>
        <h2 className="text-xl font-bold tracking-tight">EduMetrics</h2>
      </div>
      
      <div className="flex-1 flex flex-col gap-2">
        {menuItems.map((item) => (
          <button
            key={item.id}
            onClick={() => setView(item.id)}
            className={`flex items-center gap-3 p-3 rounded-xl transition-all ${
              view === item.id 
                ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/20' 
                : 'hover:bg-white hover:bg-opacity-5'
            }`}
          >
            <item.icon size={18} />
            <span className="font-medium">{item.label}</span>
          </button>
        ))}
      </div>
      
      <button 
        onClick={onLogout}
        className="flex items-center gap-3 p-3 rounded-xl hover:bg-red-500 hover:bg-opacity-10 text-red-400 transition-all mt-auto"
      >
        <LogOut size={18} />
        <span className="font-medium">Logout</span>
      </button>
    </div>
  );
};

// --- View Components ---

const AdminDashboard = ({ students, marks }) => {
  const stats = [
    { label: 'Total Students', value: students.length, icon: Users, color: 'text-indigo-500' },
    { label: 'Subjects', value: subjects.length, icon: BookOpen, color: 'text-cyan-500' },
    { label: 'Avg Grade', value: 'B+', icon: BarChart3, color: 'text-purple-500' },
    { label: 'Passing Rate', value: '88%', icon: ShieldCheck, color: 'text-green-500' },
  ];

  return (
    <div className="fade-in space-y-8">
      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        {stats.map((stat, i) => (
          <div key={i} className="glass-card p-6 flex items-center gap-4">
            <div className={`p-4 rounded-2xl bg-opacity-10 bg-white`}>
              <stat.icon className={stat.color} size={24} />
            </div>
            <div>
              <p className="text-xs opacity-50 uppercase font-bold">{stat.label}</p>
              <p className="text-2xl font-black">{stat.value}</p>
            </div>
          </div>
        ))}
      </div>
      
      <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <Card title="Quick Overview" icon={LayoutDashboard}>
          <div className="h-40 flex items-end justify-between gap-2 px-4">
            {[40, 70, 45, 90, 65, 80].map((h, i) => (
              <div key={i} className="flex-1 rounded-t-lg bg-indigo-600 bg-opacity-40 hover:bg-opacity-80 transition-all cursor-pointer" style={{ height: `${h}%` }}></div>
            ))}
          </div>
          <div className="flex justify-between mt-4 text-[10px] opacity-40 uppercase font-bold">
            <span>Jan</span><span>Feb</span><span>Mar</span><span>Apr</span><span>May</span><span>Jun</span>
          </div>
        </Card>
        
        <Card title="Recent Activity" icon={Users}>
          <div className="space-y-4">
            {students.slice(0, 3).map(s => (
              <div key={s.id} className="flex items-center justify-between p-3 rounded-lg bg-white bg-opacity-5">
                <div className="flex items-center gap-3">
                  <div className="w-8 h-8 rounded-full bg-gradient-to-tr from-indigo-500 to-cyan-500 flex items-center justify-center text-[10px] font-bold">
                    {s.name[0]}
                  </div>
                  <div>
                    <p className="text-sm font-bold">{s.name}</p>
                    <p className="text-[10px] opacity-50">Added to {s.class}</p>
                  </div>
                </div>
                <ChevronRight size={14} className="opacity-30" />
              </div>
            ))}
          </div>
        </Card>
      </div>
    </div>
  );
};

const ManageStudents = ({ students, setStudents }) => {
  const [searchTerm, setSearchTerm] = useState('');
  
  const filtered = students.filter(s => 
    s.name.toLowerCase().includes(searchTerm.toLowerCase()) || 
    s.rollNo.includes(searchTerm)
  );

  const deleteStudent = (id) => {
    setStudents(students.filter(s => s.id !== id));
  };

  return (
    <div className="fade-in">
      <div className="flex items-center justify-between mb-8">
        <h2 className="text-2xl font-bold">Students Directory</h2>
        <button className="btn-primary">
          <Plus size={18} />
          Add Student
        </button>
      </div>
      
      <Card title="Active Enrolments" icon={Users}>
        <div className="mb-6 relative">
          <Search className="absolute left-4 top-3.5 opacity-30" size={18} />
          <input 
            type="text" 
            placeholder="Search by name or roll number..."
            className="form-input pl-12"
            value={searchTerm}
            onChange={(e) => setSearchTerm(e.target.value)}
          />
        </div>
        
        <div className="overflow-x-auto">
          <table className="w-full text-left border-separate border-spacing-y-2">
            <thead>
              <tr className="text-xs uppercase opacity-40 font-bold">
                <th className="px-4 pb-2">Roll No</th>
                <th className="px-4 pb-2">Full Name</th>
                <th className="px-4 pb-2">Grade</th>
                <th className="px-4 pb-2 text-right">Actions</th>
              </tr>
            </thead>
            <tbody>
              {filtered.map(s => (
                <tr key={s.id} className="glass hover:bg-white hover:bg-opacity-5 transition-all">
                  <td className="px-4 py-4 font-mono text-sm">{s.rollNo}</td>
                  <td className="px-4 py-4 font-bold">{s.name}</td>
                  <td className="px-4 py-4"><span className="px-3 py-1 bg-indigo-500 bg-opacity-10 text-indigo-400 rounded-full text-xs">{s.class}</span></td>
                  <td className="px-4 py-4 text-right">
                    <button 
                      onClick={() => deleteStudent(s.id)}
                      className="p-2 text-red-400 hover:bg-red-500 hover:bg-opacity-10 rounded-lg transition-all"
                    >
                      <Trash2 size={16} />
                    </button>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </Card>
    </div>
  );
};

const EnterMarks = ({ students, marks, setMarks }) => {
  const [selectedStudent, setSelectedStudent] = useState('');
  const [selectedSubject, setSelectedSubject] = useState(subjects[0]);
  const [score, setScore] = useState('');

  const handleSave = () => {
    if (!selectedStudent || !score) return;
    
    // Check if exists
    const existingIndex = marks.findIndex(m => m.studentId === parseInt(selectedStudent) && m.subject === selectedSubject);
    
    if (existingIndex > -1) {
      const newMarks = [...marks];
      newMarks[existingIndex].marks = parseInt(score);
      setMarks(newMarks);
    } else {
      setMarks([...marks, { studentId: parseInt(selectedStudent), subject: selectedSubject, marks: parseInt(score) }]);
    }
    
    alert(`Saved ${score} for ${selectedSubject}`);
    setScore('');
  };

  return (
    <div className="fade-in max-w-2xl">
      <h2 className="text-2xl font-bold mb-8">Performance Entry</h2>
      
      <Card title="Grade Input" icon={BookOpen}>
        <div className="space-y-6">
          <div className="form-group">
            <label className="form-label">Select Student</label>
            <select 
              className="form-input"
              value={selectedStudent}
              onChange={(e) => setSelectedStudent(e.target.value)}
            >
              <option value="">Choose a student...</option>
              {students.map(s => <option key={s.id} value={s.id}>{s.name} ({s.rollNo})</option>)}
            </select>
          </div>
          
          <div className="grid grid-cols-2 gap-4">
            <div className="form-group">
              <label className="form-label">Subject</label>
              <select 
                className="form-input"
                value={selectedSubject}
                onChange={(e) => setSelectedSubject(e.target.value)}
              >
                {subjects.map(sub => <option key={sub} value={sub}>{sub}</option>)}
              </select>
            </div>
            
            <div className="form-group">
              <label className="form-label">Marks Obtained (Out of 100)</label>
              <input 
                type="number" 
                className="form-input" 
                max="100" min="0" 
                placeholder="0-100"
                value={score}
                onChange={(e) => setScore(e.target.value)}
              />
            </div>
          </div>
          
          <button onClick={handleSave} className="btn-primary w-full justify-center">
            Update Academic Record
          </button>
        </div>
      </Card>
    </div>
  );
};

const StudentResult = ({ student, marks }) => {
  const result = calculateResult(student.id, marks);
  const studentMarks = marks.filter(m => m.studentId === student.id);

  if (!result) {
    return (
      <div className="text-center py-20 opacity-30">
        <GraduationCap size={64} className="mx-auto mb-4" />
        <h2 className="text-xl font-bold">No Records Published Yet</h2>
      </div>
    );
  }

  return (
    <div className="fade-in space-y-8">
      <div className="flex items-center justify-between">
        <div>
          <h2 className="text-3xl font-black">{student.name}</h2>
          <p className="opacity-50 font-mono">{student.rollNo} • {student.class}</p>
        </div>
        <div className="text-right">
          <div className="text-5xl font-black text-indigo-500">{result.percentage}%</div>
          <p className="text-xs uppercase font-bold tracking-widest opacity-40">Overall Performance</p>
        </div>
      </div>
      
      <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div className="glass-card p-6 text-center">
          <p className="text-4xl font-black mb-1">{result.grade}</p>
          <p className="text-xs uppercase opacity-40">Final Grade</p>
        </div>
        <div className="glass-card p-6 text-center">
          <p className="text-4xl font-black mb-1">{result.total}</p>
          <p className="text-xs uppercase opacity-40">Total Score</p>
        </div>
        <div className="glass-card p-6 text-center">
          <p className={`text-4xl font-black mb-1 ${result.status === 'Pass' ? 'text-green-500' : 'text-red-500'}`}>{result.status}</p>
          <p className="text-xs uppercase opacity-40">Outcome</p>
        </div>
      </div>
      
      <Card title="Subject Details" icon={BookOpen}>
        <div className="space-y-4">
          {studentMarks.map((m, i) => (
            <div key={i} className="flex items-center justify-between p-4 glass">
              <div className="font-bold">{m.subject}</div>
              <div className="flex items-center gap-4">
                <div className="w-32 h-2 bg-white bg-opacity-10 rounded-full overflow-hidden">
                  <div className="h-full bg-indigo-500" style={{ width: `${m.marks}%` }}></div>
                </div>
                <span className="font-mono font-bold w-8 text-right">{m.marks}</span>
              </div>
            </div>
          ))}
        </div>
      </Card>
    </div>
  );
};

// --- Main App ---

export default function App() {
  const [user, setUser] = useState(null);
  const [view, setView] = useState('dashboard');
  const [darkMode, setDarkMode] = useState(true);
  const [students, setStudents] = useState(initialStudents);
  const [marks, setMarks] = useState(initialMarks);

  useEffect(() => {
    document.body.className = darkMode ? '' : 'light';
  }, [darkMode]);

  if (!user) return <Login onLogin={setUser} />;

  return (
    <div className="app-container">
      <Sidebar 
        view={view} 
        setView={setView} 
        onLogout={() => setUser(null)} 
        userType={user}
      />
      
      <main className="main-content">
        <header className="flex justify-between items-center mb-10">
          <div>
            <h1 className="text-xs uppercase tracking-widest font-black opacity-30 mb-1">
              EduMetrics Portal / {view.replace('-', ' ')}
            </h1>
            <p className="text-xl font-bold">Welcome back, {user === 'admin' ? 'System Administrator' : 'Guest Student'}</p>
          </div>
          <div className="flex items-center gap-4">
            <ThemeToggle darkMode={darkMode} setDarkMode={setDarkMode} />
            <div className="flex items-center gap-3 glass p-2 pr-4 rounded-full">
              <div className="w-8 h-8 rounded-full bg-indigo-600 flex items-center justify-center text-xs font-bold text-white shadow-lg shadow-indigo-500/40">
                {user[0].toUpperCase()}
              </div>
              <span className="text-sm font-bold opacity-80">{user === 'admin' ? 'Admin' : 'Student'}</span>
            </div>
          </div>
        </header>
        
        {user === 'admin' ? (
          <>
            {view === 'dashboard' && <AdminDashboard students={students} marks={marks} />}
            {view === 'students' && <ManageStudents students={students} setStudents={setStudents} />}
            {view === 'marks' && <EnterMarks students={students} marks={marks} setMarks={setMarks} />}
            {view === 'reports' && (
               <Card title="Consolidated Results" icon={BarChart3}>
                  <div className="space-y-4">
                    {students.map(s => {
                      const res = calculateResult(s.id, marks);
                      return (
                        <div key={s.id} className="p-4 glass flex justify-between items-center">
                          <div>
                            <p className="font-bold">{s.name}</p>
                            <p className="text-[10px] opacity-40">{s.rollNo}</p>
                          </div>
                          <div className="text-right">
                             <p className="font-black text-indigo-400">{res ? res.grade : 'N/A'}</p>
                             <p className="text-[10px] opacity-40">{res ? res.percentage + '%' : 'Pending'}</p>
                          </div>
                        </div>
                      );
                    })}
                  </div>
               </Card>
            )}
          </>
        ) : (
          <StudentResult student={students[0]} marks={marks} />
        )}
      </main>
    </div>
  );
}
