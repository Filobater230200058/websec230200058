@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="text-center mb-4">🎓 GPA Simulator</h2>

    <div class="card p-4 shadow-sm">
        <div class="row mb-3">
            <div class="col-md-8">
                <select id="courseSelect" class="form-select">
                    @foreach($courses as $c)
                        <option value="{{ $c['code'] }}" data-title="{{ $c['title'] }}" data-credit="{{ $c['credit'] }}">
                            {{ $c['code'] }} - {{ $c['title'] }} ({{ $c['credit'] }} CH)
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <select id="gradeSelect" class="form-select">
                    <option>A+</option>
                    <option>A</option>
                    <option>B+</option>
                    <option>B</option>
                    <option>C+</option>
                    <option>C</option>
                    <option>D</option>
                    <option>F</option>
                </select>
            </div>
        </div>

        <button class="btn btn-success mb-3" onclick="addCourse()">Add Course</button>

        <table class="table table-bordered text-center">
            <thead class="table-dark">
                <tr>
                    <th>Code</th>
                    <th>Title</th>
                    <th>Credit Hours</th>
                    <th>Grade</th>
                    <th>Points</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="coursesTableBody">
                <!-- rows will be injected here -->
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="2" class="text-end">Totals:</th>
                    <th id="totalCredits">0</th>
                    <th>—</th>
                    <th id="totalPoints">0.00</th>
                    <th>GPA: <span id="gpa">0.00</span></th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<!-- Script -->
<script>
    // Map grades to grade points (تقدر تعدل حسب نظامك)
    const gradePoints = {
        'A+': 4.0,
        'A': 4.0,
        'B+': 3.5,
        'B': 3.0,
        'C+': 2.5,
        'C': 2.0,
        'D': 1.0,
        'F': 0.0
    };

    // Keep a map of added courses to prevent duplicates
    const addedCourses = new Map();

    function addCourse() {
        const courseSelect = document.getElementById('courseSelect');
        const gradeSelect = document.getElementById('gradeSelect');

        const code = courseSelect.value;
        const title = courseSelect.selectedOptions[0].dataset.title;
        const credit = parseFloat(courseSelect.selectedOptions[0].dataset.credit) || 0;
        const grade = gradeSelect.value;

        if (!code) {
            alert('Please select a course.');
            return;
        }

        if (addedCourses.has(code)) {
            alert('Course already added.');
            return;
        }

        const gp = gradePoints[grade] ?? 0;
        const points = gp * credit;

        // create row
        const tbody = document.getElementById('coursesTableBody');
        const tr = document.createElement('tr');
        tr.dataset.code = code;

        tr.innerHTML = `
            <td>${escapeHtml(code)}</td>
            <td>${escapeHtml(title)}</td>
            <td class="credit">${credit.toFixed(2)}</td>
            <td class="grade">${escapeHtml(grade)}</td>
            <td class="points">${points.toFixed(2)}</td>
            <td><button class="btn btn-sm btn-danger" onclick="removeCourse('${code}')">Remove</button></td>
        `;

        tbody.appendChild(tr);
        addedCourses.set(code, { credit, grade, points });

        updateTotals();
    }

    function removeCourse(code) {
        const tbody = document.getElementById('coursesTableBody');
        const row = tbody.querySelector(`tr[data-code="${cssEscape(code)}"]`);
        if (row) row.remove();
        addedCourses.delete(code);
        updateTotals();
    }

    function updateTotals() {
        let totalCredits = 0;
        let totalPoints = 0;

        // recalc from DOM (safer when edits are allowed)
        document.querySelectorAll('#coursesTableBody tr').forEach(tr => {
            const credit = parseFloat(tr.querySelector('.credit').textContent) || 0;
            const points = parseFloat(tr.querySelector('.points').textContent) || 0;
            totalCredits += credit;
            totalPoints += points;
        });

        const gpa = totalCredits > 0 ? (totalPoints / totalCredits) : 0;

        document.getElementById('totalCredits').textContent = totalCredits.toFixed(2);
        document.getElementById('totalPoints').textContent = totalPoints.toFixed(2);
        document.getElementById('gpa').textContent = gpa.toFixed(2);
    }

    // Basic helpers to avoid injection and selector issues
    function escapeHtml(text) {
        return String(text)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    // CSS escape for attribute selector (for codes with special chars)
    function cssEscape(str) {
        return CSS && CSS.escape ? CSS.escape(str) : str.replace(/([#.;?&,:<>~+*^$[\]()"'=!|/\\])/g, '\\$1');
    }
</script>
@endsection