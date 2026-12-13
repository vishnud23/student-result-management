export const initialStudents = [
  { id: 1, name: 'John Doe', rollNo: 'R101', class: '10th Grade', email: 'john@edu.com' },
  { id: 2, name: 'Jane Smith', rollNo: 'R102', class: '10th Grade', email: 'jane@edu.com' },
  { id: 3, name: 'Robert Wilson', rollNo: 'R103', class: '10th Grade', email: 'robert@edu.com' },
];

export const initialMarks = [
  { studentId: 1, subject: 'Mathematics', marks: 85 },
  { studentId: 1, subject: 'Science', marks: 78 },
  { studentId: 1, subject: 'English', marks: 92 },
  { studentId: 2, subject: 'Mathematics', marks: 45 },
  { studentId: 2, subject: 'Science', marks: 52 },
  { studentId: 2, subject: 'English', marks: 48 },
  { studentId: 3, subject: 'Mathematics', marks: 72 },
  { studentId: 3, subject: 'Science', marks: 81 },
  { studentId: 3, subject: 'English', marks: 75 },
];

export const subjects = ['Mathematics', 'Science', 'English', 'History', 'Physics'];

export const calculateResult = (studentId, marks) => {
  const studentMarks = marks.filter(m => m.studentId === studentId);
  if (studentMarks.length === 0) return null;
  
  const total = studentMarks.reduce((sum, m) => sum + m.marks, 0);
  const percentage = (total / (studentMarks.length * 100)) * 100;
  
  let grade = 'F';
  if (percentage >= 90) grade = 'A+';
  else if (percentage >= 80) grade = 'A';
  else if (percentage >= 70) grade = 'B';
  else if (percentage >= 60) grade = 'C';
  else if (percentage >= 50) grade = 'D';
  else if (percentage >= 40) grade = 'E';
  
  return {
    total,
    percentage: percentage.toFixed(2),
    grade,
    status: percentage >= 40 ? 'Pass' : 'Fail'
  };
};
