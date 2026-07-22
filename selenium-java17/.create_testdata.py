import os
import zipfile

path = os.path.join('src', 'test', 'resources', 'testdata.xlsx')
os.makedirs(os.path.dirname(path), exist_ok=True)
rows = [
    ['TestCaseID', 'Username', 'Password', 'ExpectedMessage', 'Scenario'],
    ['TC01', 'Admin', 'admin123', 'Dashboard', 'Valid login navigates to dashboard'],
    ['TC02', 'Admin', 'wrongpass', 'Invalid credentials', 'Invalid password shows error'],
    ['TC03', 'wronguser', 'admin123', 'Invalid credentials', 'Invalid username shows error'],
    ['TC04', '', 'admin123', 'Required', 'Empty username shows error'],
    ['TC05', 'Admin', '', 'Required', 'Empty password shows error'],
]

content_types = '''<?xml version="1.0" encoding="UTF-8"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
  <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
  <Default Extension="xml" ContentType="application/xml"/>
  <Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>
  <Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>
  <Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>
  <Override PartName="/docProps/core.xml" ContentType="application/vnd.openxmlformats-package.core-properties+xml"/>
  <Override PartName="/docProps/app.xml" ContentType="application/vnd.openxmlformats-officedocument.extended-properties+xml"/>
</Types>'''
rels = '''<?xml version="1.0" encoding="UTF-8"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>
</Relationships>'''
workbook = '''<?xml version="1.0" encoding="UTF-8"?>
<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
  <sheets>
    <sheet name="LoginData" sheetId="1" r:id="rId1"/>
  </sheets>
</workbook>'''
workbook_rels = '''<?xml version="1.0" encoding="UTF-8"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>
  <Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>
</Relationships>'''
styles = '''<?xml version="1.0" encoding="UTF-8"?>
<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
  <fonts count="1"><font><sz val="11"/><color theme="1"/><name val="Calibri"/><family val="2"/></font></fonts>
  <fills count="2"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill></fills>
  <borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>
  <cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>
  <cellXfs count="1"><xf numFmtId="0" fontId="0" borderId="0" fillId="0" xfId="0"/></cellXfs>
</styleSheet>'''
core = '''<?xml version="1.0" encoding="UTF-8"?>
<cp:coreProperties xmlns:cp="http://schemas.openxmlformats.org/package/2006/metadata/core-properties" xmlns:dc="http://purl.org/dc/elements/1.1/" xmlns:dcterms="http://purl.org/dc/terms/" xmlns:dcmitype="http://purl.org/dc/dcmitype/" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">
  <dc:creator>Automation</dc:creator>
  <cp:lastModifiedBy>Automation</cp:lastModifiedBy>
  <dcterms:created xsi:type="dcterms:W3CDTF">2024-01-01T00:00:00Z</dcterms:created>
  <dcterms:modified xsi:type="dcterms:W3CDTF">2024-01-01T00:00:00Z</dcterms:modified>
</cp:coreProperties>'''
app = '''<?xml version="1.0" encoding="UTF-8"?>
<Properties xmlns="http://schemas.openxmlformats.org/officeDocument/2006/extended-properties" xmlns:vt="http://schemas.openxmlformats.org/officeDocument/2006/docPropsVTypes">
  <Application>Microsoft Excel</Application>
</Properties>'''

sheet_xml = ['''<?xml version="1.0" encoding="UTF-8"?>
<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
  <sheetData>''']
for r, row in enumerate(rows, start=1):
    sheet_xml.append(f'    <row r="{r}">')
    for c, value in enumerate(row, start=1):
        col = ''
        n = c
        while n:
            n, rem = divmod(n-1, 26)
            col = chr(65 + rem) + col
        cell_ref = f'{col}{r}'
        if value == '':
            sheet_xml.append(f'      <c r="{cell_ref}" t="inlineStr"><is><t></t></is></c>')
        else:
            escaped = str(value).replace('&', '&amp;').replace('<', '&lt;').replace('>', '&gt;')
            sheet_xml.append(f'      <c r="{cell_ref}" t="inlineStr"><is><t>{escaped}</t></is></c>')
    sheet_xml.append('    </row>')
sheet_xml.append('  </sheetData>\n</worksheet>')
with zipfile.ZipFile(path, 'w', compression=zipfile.ZIP_DEFLATED) as z:
    z.writestr('[Content_Types].xml', content_types)
    z.writestr('_rels/.rels', rels)
    z.writestr('xl/workbook.xml', workbook)
    z.writestr('xl/_rels/workbook.xml.rels', workbook_rels)
    z.writestr('xl/worksheets/sheet1.xml', '\n'.join(sheet_xml))
    z.writestr('xl/styles.xml', styles)
    z.writestr('docProps/core.xml', core)
    z.writestr('docProps/app.xml', app)
print('Created', os.path.exists(path), os.path.getsize(path))
