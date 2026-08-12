const encode = require('plantuml-encoder');
const fs = require('fs');
const path = require('path');

const diagrams = [
    { file: 'docs/erd.puml', name: 'ERD Diagram' },
    { file: 'docs/lrs.puml', name: 'LRS Diagram' },
    { file: 'docs/class_diagram.puml', name: 'Class Diagram' }
];

console.log('=== PLANTUML DIAGRAM RENDER URLS ===\n');

for (const diagram of diagrams) {
    try {
        const content = fs.readFileSync(diagram.file, 'utf8');
        const encoded = encode.encode(content);
        const url = `https://www.plantuml.com/plantuml/png/${encoded}`;
        const editorUrl = `https://www.plantuml.com/plantuml/uml/${encoded}`;
        
        console.log(`📊 ${diagram.name}`);
        console.log(`   File: ${diagram.file}`);
        console.log(`   PNG:  ${url}`);
        console.log(`   Edit: ${editorUrl}`);
        console.log('');
    } catch (err) {
        console.error(`❌ Error encoding ${diagram.file}:`, err.message);
        console.log('');
    }
}

console.log('=== DONE ===');
