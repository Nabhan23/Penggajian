import encode from 'plantuml-encoder';
import fs from 'fs';

const diagrams = [
    { file: 'docs/erd.puml', name: '📊 ERD Diagram' },
    { file: 'docs/lrs.puml', name: '📋 LRS Diagram' },
    { file: 'docs/class_diagram.puml', name: '🏗️ Class Diagram' }
];

console.log('\n============================================');
console.log('   PLANTUML DIAGRAM RENDER URLS');
console.log('============================================\n');

for (const diagram of diagrams) {
    try {
        const content = fs.readFileSync(diagram.file, 'utf8');
        const encoded = encode.encode(content);
        const url = `https://www.plantuml.com/plantuml/png/${encoded}`;
        const editorUrl = `https://www.plantuml.com/plantuml/uml/${encoded}`;
        
        console.log(`${diagram.name}`);
        console.log(`   File: ${diagram.file}`);
        console.log(`   PNG Link: ${url}\n`);
    } catch (err) {
        console.error(`❌ Error encoding ${diagram.file}:`, err.message);
    }
}

console.log('\n✅ Done!');
