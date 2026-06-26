import { useState, useEffect } from 'react';
import './App.css';

const CATEGORIES = ['Analgetik','Antibiotik',"Me'da-ichak",'Sovuq va gripp','Vitaminlar'];
const SUPPLIERS = ['FarmOpt Servis','SihatFarm','Dori Tarqatuv MChJ'];

let items = [
  {id:'RX-26-0008',name:'Azitromisin 250mg',cat:'Antibiotik',sup:'FarmOpt Servis',price:21000,qty:0,unit:'quti',exp:'2026-11-01',added:'2026-06-19'},
  {id:'RX-26-0007',name:'Mezim Forte 10000',cat:"Me'da-ichak",sup:'SihatFarm',price:15500,qty:35,unit:'quti',exp:'2027-09-12',added:'2026-06-19'},
  {id:'RX-26-0006',name:'Teraflu issiq ichimlik',cat:'Sovuq va gripp',sup:'SihatFarm',price:9800,qty:5,unit:'quti',exp:'2026-07-05',added:'2026-06-19'},
  {id:'RX-26-0005',name:'Aspirin Cardio 100mg',cat:'Analgetik',sup:'FarmOpt Servis',price:5200,qty:60,unit:'quti',exp:'2027-03-20',added:'2026-06-19'},
  {id:'RX-26-0004',name:'Ibuprofen 400mg',cat:'Analgetik',sup:'Dori Tarqatuv MChJ',price:4500,qty:8,unit:'quti',exp:'2026-08-10',added:'2026-06-19'},
  {id:'RX-26-0003',name:'Paratsetamol 500mg',cat:'Analgetik',sup:'Dori Tarqatuv MChJ',price:3000,qty:200,unit:'quti',exp:'2027-01-15',added:'2026-06-19'},
  {id:'RX-26-0002',name:'Vitamin C 500mg',cat:'Vitaminlar',sup:'SihatFarm',price:12000,qty:45,unit:'blister',exp:'2027-05-20',added:'2026-06-19'},
  {id:'RX-26-0001',name:'Loratadin 10mg',cat:'Analgetik',sup:'FarmOpt Servis',price:8500,qty:30,unit:'quti',exp:'2027-04-10',added:'2026-06-19'},
];

function App() {
  const [view, setView] = useState('list');
  const [search, setSearch] = useState('');
  const [catFilter, setCatFilter] = useState('');
  const [statusFilter, setStatusFilter] = useState('');
  const [editId, setEditId] = useState(null);
  const [deleteTarget, setDeleteTarget] = useState(null);
  const [toast, setToast] = useState({ show: false, msg: '' });
  const [formData, setFormData] = useState({
    name: '', cat: '', sup: '', price: '', qty: '', unit: 'dona', exp: ''
  });

  const now = new Date('2026-06-26');

  const statusOf = (item) => {
    const exp = new Date(item.exp);
    const days = Math.floor((exp - now) / (1000 * 60 * 60 * 24));
    if (item.qty === 0 || days < 0) return 'tugagan';
    if (item.qty < 10 || days <= 30) return 'kam';
    return 'yaxshi';
  };

  const badgeLabel = (item) => {
    const exp = new Date(item.exp);
    const days = Math.floor((exp - now) / (1000 * 60 * 60 * 24));
    if (days < 0) return { cls: 'tugagan', txt: '⚠ TUGAGAN' };
    if (item.qty === 0) return { cls: 'tugagan', txt: '⚠ TUGAGAN' };
    if (days <= 30) return { cls: 'yaqin', txt: days + ' KUN QOLDI' };
    if (item.qty < 10) return { cls: 'kam', txt: 'KAM QOLDI' };
    return null;
  };

  const fmt = (n) => n.toLocaleString('uz-UZ');
  const fmtDate = (d) => {
    if (!d) return '—';
    const [y, m, dd] = d.split('-');
    return dd + '.' + m + '.' + y;
  };

  const stats = {
    total: items.length,
    value: items.reduce((s, i) => s + i.price * i.qty, 0),
    kam: items.filter(i => statusOf(i) === 'kam').length,
    tug: items.filter(i => statusOf(i) === 'tugagan').length,
  };

  const filteredItems = items.filter(i => {
    if (search && !i.name.toLowerCase().includes(search.toLowerCase())) return false;
    if (catFilter && i.cat !== catFilter) return false;
    if (statusFilter && statusOf(i) !== statusFilter) return false;
    return true;
  });

  const categories = [...new Set(items.map(i => i.cat))];

  const showToast = (msg) => {
    setToast({ show: true, msg });
    setTimeout(() => setToast({ show: false, msg: '' }), 2500);
  };

  const showView = (v) => {
    setView(v);
    if (v === 'list') {
      setSearch('');
      setCatFilter('');
      setStatusFilter('');
    }
  };

  const showAdd = () => {
    setEditId(null);
    setFormData({ name: '', cat: '', sup: '', price: '', qty: '', unit: 'dona', exp: '' });
    setView('add');
  };

  const showEdit = (id) => {
    const item = items.find(i => i.id === id);
    if (!item) return;
    setEditId(id);
    setFormData({
      name: item.name,
      cat: item.cat,
      sup: item.sup,
      price: item.price,
      qty: item.qty,
      unit: item.unit,
      exp: item.exp,
    });
    setView('add');
  };

  const saveItem = () => {
    const { name, price, qty } = formData;
    if (!name.trim()) { showToast('Preparat nomini kiriting!'); return; }
    if (!price) { showToast('Narxni kiriting!'); return; }

    if (editId) {
      const item = items.find(i => i.id === editId);
      item.name = name;
      item.cat = formData.cat;
      item.sup = formData.sup;
      item.price = parseFloat(price);
      item.qty = parseInt(qty) || 0;
      item.unit = formData.unit || 'dona';
      item.exp = formData.exp;
      showToast('Preparat yangilandi!');
    } else {
      const newId = 'RX-26-' + String(items.length + 1).padStart(4, '0');
      const now = new Date();
      const dd = String(now.getDate()).padStart(2, '0');
      const mm = String(now.getMonth() + 1).padStart(2, '0');
      const yyyy = now.getFullYear();
      items.unshift({
        id: newId,
        name,
        cat: formData.cat,
        sup: formData.sup,
        price: parseFloat(price),
        qty: parseInt(qty) || 0,
        unit: formData.unit || 'dona',
        exp: formData.exp,
        added: `${yyyy}-${mm}-${dd}`,
      });
      showToast("Yangi preparat qo'shildi!");
    }
    setView('list');
  };

  const askDelete = (id) => {
    const item = items.find(i => i.id === id);
    if (!item) return;
    setDeleteTarget(id);
  };

  const confirmDelete = () => {
    items = items.filter(i => i.id !== deleteTarget);
    setDeleteTarget(null);
    showToast("Preparat o'chirildi");
  };

  const handleInputChange = (e) => {
    const { name, value } = e.target;
    setFormData(prev => ({ ...prev, [name]: value }));
  };

  return (
    <div className="pharmacy-app">
      <nav className="navbar">
        <div className="logo">
          <div className="logo-icon">Rx</div>
          <div>
            <div className="logo-text">Dorixona</div>
            <div className="logo-sub">Ombor boshqaruv tizimi</div>
          </div>
        </div>
        <div className="nav-right">
          <button className={`nav-btn ${view === 'list' ? 'active' : ''}`} onClick={() => showView('list')}>
            Ro'yxat
          </button>
          <button className="nav-btn primary" onClick={showAdd}>
            + Yangi preparat
          </button>
        </div>
      </nav>

      {view === 'list' && (
        <div className="main">
          <div className="page-header">
            <div>
              <div className="section-label">Ombor holati</div>
              <h1 className="page-title">Preparatlar ro'yxati</h1>
              <p className="page-desc">Joriy zaxiradagi barcha dorilar, narxlari va yaroqlilik muddatlari.</p>
            </div>
            <button className="add-btn" onClick={showAdd}>
              + Yangi preparat
            </button>
          </div>

          <div className="stats">
            <div className="stat-card">
              <div className="stat-label">Jami nomlanish</div>
              <div className="stat-val">{stats.total}</div>
            </div>
            <div className="stat-card">
              <div className="stat-label">Ombor qiymati</div>
              <div className="stat-val">{fmt(stats.value)} so'm</div>
            </div>
            <div className="stat-card warn">
              <div className="stat-label">Kam qolgan</div>
              <div className="stat-val warn">{stats.kam}</div>
            </div>
            <div className="stat-card danger">
              <div className="stat-label">Muddati yaqin/o'tgan</div>
              <div className="stat-val danger">{stats.tug}</div>
            </div>
          </div>

          <div className="search-box">
            <div className="search-title">Qidiruv va filtr</div>
            <div className="search-row">
              <input
                className="search-input"
                placeholder="Preparat nomi bo'yicha qidirish..."
                value={search}
                onChange={(e) => setSearch(e.target.value)}
              />
              <select className="filter-select" value={catFilter} onChange={(e) => setCatFilter(e.target.value)}>
                <option value="">Barcha kategoriyalar</option>
                {categories.map(c => (
                  <option key={c} value={c}>{c}</option>
                ))}
              </select>
              <select className="filter-select" value={statusFilter} onChange={(e) => setStatusFilter(e.target.value)}>
                <option value="">Barcha holatlar</option>
                <option value="tugagan">Muddati o'tgan / tugagan</option>
                <option value="kam">Diqqat talab qiladi</option>
                <option value="yaxshi">Yaxshi holatda</option>
              </select>
            </div>
          </div>

          {filteredItems.length === 0 ? (
            <div className="empty">Hech qanday preparat topilmadi</div>
          ) : (
            <div className="cards-grid">
              {filteredItems.map(item => {
                const st = statusOf(item);
                const bdg = badgeLabel(item);
                const exp = new Date(item.exp);
                const days = Math.floor((exp - now) / (1000 * 60 * 60 * 24));
                const expClass = days < 0 ? 'danger' : days <= 30 ? 'expire-warn' : '';
                const qtyClass = item.qty === 0 ? 'danger' : item.qty < 10 ? 'warn' : '';

                return (
                  <div key={item.id} className={`card ${st === 'tugagan' ? 'tugagan' : st === 'kam' ? 'kam' : ''}`}>
                    {bdg && <span className={`badge ${bdg.cls}`}>{bdg.txt}</span>}
                    <div className="card-id">{item.id}</div>
                    <div className="card-name">{item.name}</div>
                    <div className="card-tags">
                      <span className="tag">{item.cat}</span>
                      <span className="tag">{item.sup}</span>
                    </div>
                    <div className="card-meta">
                      <div>
                        <div className="meta-label">Narxi</div>
                        <div className="meta-val">{fmt(item.price)} so'm</div>
                      </div>
                      <div>
                        <div className="meta-label">Miqdori</div>
                        <div className={`meta-val ${qtyClass}`}>{item.qty} {item.unit}</div>
                      </div>
                      <div>
                        <div className="meta-label">Yaroqlilik</div>
                        <div className={`meta-val ${expClass}`}>{fmtDate(item.exp)}</div>
                      </div>
                      <div>
                        <div className="meta-label">Qo'shilgan</div>
                        <div className="meta-val">{fmtDate(item.added)}</div>
                      </div>
                    </div>
                    <div className="card-actions">
                      <button className="btn-edit" onClick={() => showEdit(item.id)}>Tahrirlash</button>
                      <button className="btn-del" onClick={() => askDelete(item.id)}>O'chirish</button>
                    </div>
                  </div>
                );
              })}
            </div>
          )}
        </div>
      )}

      {view === 'add' && (
        <div className="main">
          <div className="page-header">
            <div>
              <h1 className="page-title">{editId ? 'Preparatni tahrirlash' : "Preparat qo'shish"}</h1>
              <p className="page-desc">
                Ombordagi yangi dorini ro'yxatga kiriting. Majburiy maydonlar <span className="req">*</span> bilan belgilangan.
              </p>
            </div>
            <button className="back-btn" onClick={() => showView('list')}>
              ← Ro'yxatga qaytish
            </button>
          </div>

          <div className="form-container">
            <div className="form-title">Preparat ma'lumotlari</div>
            <div className="form-group">
              <label className="form-label">Preparat nomi <span className="req">*</span></label>
              <input
                className="form-input"
                name="name"
                placeholder="Masalan: Amoksisillin 500mg"
                value={formData.name}
                onChange={handleInputChange}
              />
            </div>
            <div className="form-row">
              <div className="form-group">
                <label className="form-label">Kategoriya</label>
                <select className="form-select" name="cat" value={formData.cat} onChange={handleInputChange}>
                  <option value="">— Tanlanmagan —</option>
                  {CATEGORIES.map(c => (
                    <option key={c} value={c}>{c}</option>
                  ))}
                </select>
              </div>
              <div className="form-group">
                <label className="form-label">Ta'minotchi</label>
                <select className="form-select" name="sup" value={formData.sup} onChange={handleInputChange}>
                  <option value="">— Tanlanmagan —</option>
                  {SUPPLIERS.map(s => (
                    <option key={s} value={s}>{s}</option>
                  ))}
                </select>
              </div>
            </div>
            <div className="form-row">
              <div className="form-group">
                <label className="form-label">Narxi (so'm) <span className="req">*</span></label>
                <input
                  className="form-input"
                  name="price"
                  type="number"
                  min="0"
                  placeholder="0.00"
                  value={formData.price}
                  onChange={handleInputChange}
                />
              </div>
              <div className="form-group">
                <label className="form-label">Miqdori <span className="req">*</span></label>
                <input
                  className="form-input"
                  name="qty"
                  type="number"
                  min="0"
                  placeholder="0"
                  value={formData.qty}
                  onChange={handleInputChange}
                />
              </div>
            </div>
            <div className="form-row">
              <div className="form-group">
                <label className="form-label">O'lchov birligi</label>
                <input
                  className="form-input"
                  name="unit"
                  placeholder="dona"
                  value={formData.unit}
                  onChange={handleInputChange}
                />
                <div className="form-hint">Masalan: quti, dona, flakon, blister.</div>
              </div>
              <div className="form-group">
                <label className="form-label">Yaroqlilik muddati</label>
                <input
                  className="form-input"
                  name="exp"
                  type="date"
                  value={formData.exp}
                  onChange={handleInputChange}
                />
              </div>
            </div>
            <div className="form-actions">
              <button className="btn-save" onClick={saveItem}>
                {editId ? 'Saqlash' : "Qo'shish"}
              </button>
              <button className="btn-cancel" onClick={() => showView('list')}>Bekor qilish</button>
            </div>
          </div>
        </div>
      )}

      {deleteTarget && (
        <div className="modal-overlay open" onClick={confirmDelete}>
          <div className="confirm-box" onClick={(e) => e.stopPropagation()}>
            <div className="confirm-title">O'chirishni tasdiqlang</div>
            <div className="confirm-text">
              "{items.find(i => i.id === deleteTarget)?.name}" preparatini o'chirishni tasdiqlaysizmi? Bu amalni bekor qilib bo'lmaydi.
            </div>
            <div className="confirm-actions">
              <button className="btn-cancel" onClick={() => setDeleteTarget(null)}>Bekor qilish</button>
              <button className="btn-del" onClick={confirmDelete}>O'chirish</button>
            </div>
          </div>
        </div>
      )}

      {toast.show && <div className="toast show">{toast.msg}</div>}
    </div>
  );
}

export default App;